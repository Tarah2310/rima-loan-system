<?php include 'config.php';
if(!isset($_SESSION['user_id'])){ header("Location: index.php"); exit(); }
$products=$conn->query("SELECT * FROM loan_products");
$msg="";
// Auto Ref
$cnt=$conn->query("SELECT COUNT(*)+1 as c FROM loan_applications")->fetch_assoc()['c'];
$ref="RIMA/".date('Y')."/".str_pad($cnt,4,"0",STR_PAD_LEFT);

if($_SERVER['REQUEST_METHOD']=='POST'){
 $ref=$_POST['ref']; $date=$_POST['app_date']; $pid=$_POST['product'];
 $name=$_POST['applicant_name']; $acc_name=$_POST['account_name']; $acc_no=$_POST['account_number'];
 $bvn=$_POST['bvn']; $phone=$_POST['phone']; $addr=$_POST['address']; $nok=$_POST['next_of_kin'];
 $grantor=$_POST['grantor_name']; $gacc=$_POST['grantor_account_no'];
 $hect=$_POST['hectares']?:0; $farm_loc=$_POST['farm_location'];
 $req=$_POST['requested_amount']; $salary=$_POST['customer_salary']?:0; $existing=$_POST['existing_loan_balance']?:0;

 $p=$conn->query("SELECT * FROM loan_products WHERE id=$pid")->fetch_assoc();
 $fee_per=$p['processing_fee_percent']; $int_per=$p['interest_percent']; $tenor=$p['tenor_months'];
 // For now Approved = Requested (Officer will edit later, but we calculate on Requested)
 $approved=$req;
 $fee=round($approved*$fee_per/100,2);
 $net=round($approved-$fee,2);
 $interest=round($approved*$int_per/100,2);
 $total=round($approved+$interest,2);
 $monthly=round($total/$tenor,2);

 $stmt=$conn->prepare("INSERT INTO loan_applications (application_ref,application_date,loan_product_id,applicant_name,account_name,account_number,bvn,phone,address,next_of_kin,grantor_name,grantor_account_no,hectares,farm_location,requested_amount,approved_amount,customer_salary,existing_loan_balance,processing_fee_amount,net_disbursement,interest_amount,total_repayable,monthly_repayment) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
 $stmt->bind_param("ssisssssssssssddddddddd",$ref,$date,$pid,$name,$acc_name,$acc_no,$bvn,$phone,$addr,$nok,$grantor,$gacc,$hect,$farm_loc,$req,$approved,$salary,$existing,$fee,$net,$interest,$total,$monthly);
 if($stmt->execute()){
   $app_id=$conn->insert_id;
   // Create repayment schedule
   $principal_per=round($approved/$tenor,2); $interest_per=round($interest/$tenor,2);
   for($i=1;$i<=$tenor;$i++){
     // Civil: Feb to Dec, 25th. Others: next months 25th
     $due=date('Y-m-25', strtotime("+$i month"));
     if($p['product_code']=='CIVIL'){ $due=date('Y-'.(1+$i).'-25'); if($i==11) $due=date('Y-12-25'); }
     $conn->query("INSERT INTO repayment_schedule (application_id,installment_no,due_date,principal_amount,interest_amount,total_due) VALUES ($app_id,$i,'$due',$principal_per,$interest_per,$monthly)");
   }
   log_audit($conn,$_SESSION['user_id'],$_SESSION['username'],"Created application $ref");
   $msg="SUCCESS! $ref Created. Fee: N$fee | Net: N$net | Interest: N$interest | Monthly: N$monthly for $tenor months";
 } else $msg="Error: ".$conn->error;
}
?>
<!DOCTYPE html><html><head><meta name="viewport" content="width=device-width,initial-scale=1"><title>New Application</title>
<style>body{font-family:Arial;background:#f1f8e9;margin:0}.top{background:#1b5e20;color:#fff;padding:12px 20px}.top img{height:45px;background:#fff;border-radius:6px}.wrap{padding:20px;max-width:700px;margin:auto}.card{background:#fff;padding:20px;border-radius:10px}input,select,textarea{width:100%;padding:9px;margin:6px 0;border:1px solid #ccc;border-radius:6px}button{padding:12px 20px;background:#1b5e20;color:#fff;border:none;border-radius:6px;font-weight:bold}h3{color:#1b5e20;border-bottom:2px solid #1b5e20}</style></head>
<body><div class="top"><img src="logo.png"> <b>RIMA MFB - New Application</b> | <a href="dashboard.php" style="color:#fff">Back</a></div>
<div class="wrap"><div class="card">
<?php if($msg) echo "<p style='background:#e8f5e9;padding:10px;border-radius:6px'>$msg</p>"; ?>
<form method="POST">
<h3>Application Info</h3>
<label>Application Ref</label><input name="ref" value="<?php echo $ref; ?>" readonly>
<label>Application Date</label><input type="date" name="app_date" value="<?php echo date('Y-m-d'); ?>" required>
<label>Loan Type</label><select name="product" required><option value="">-- Select --</option><?php $products=$conn->query("SELECT * FROM loan_products"); while($r=$products->fetch_assoc()){ echo "<option value='{$r['id']}'>{$r['product_name']} - Fee {$r['processing_fee_percent']}% Interest {$r['interest_percent']}% - {$r['tenor_months']} months</option>"; } ?></select>
<h3>Applicant</h3>
<label>Applicant Name</label><input name="applicant_name" required>
<label>Account Name</label><input name="account_name">
<label>Account Number</label><input name="account_number">
<label>BVN (11 digits)</label><input name="bvn" maxlength="11" required>
<label>Phone</label><input name="phone">
<label>Address</label><textarea name="address"></textarea>
<label>Next of Kin (Civil)</label><input name="next_of_kin">
<h3>Grantor - Civil Only</h3>
<label>Grantor Name</label><input name="grantor_name">
<label>Grantor Account No</label><input name="grantor_account_no">
<h3>Farmers Only</h3>
<label>Hectares</label><input type="number" step="0.01" name="hectares">
<label>Farm Location</label><input name="farm_location">
<h3>Amount - Office Use</h3>
<label>Requested Amount</label><input type="number" step="0.01" name="requested_amount" required>
<label>Customer Salary</label><input type="number" step="0.01" name="customer_salary">
<label>Existing Loan Balance</label><input type="number" step="0.01" name="existing_loan_balance">
<button>CREATE APPLICATION + AUTO CALCULATE</button>
</form>
<p style="font-size:12px;color:#666">Example: Civil 100,000 → Fee 10,000 | Net 90,000 | Interest 7,500 | Monthly 9,772.73 x 11</p>
</div></div></body></html>