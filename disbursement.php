<?php session_start(); include 'config.php';
if(!isset($_SESSION['user_id'])){ header("Location: index.php"); exit(); }
$role=strtolower(trim($_SESSION['role'])); $msg="";

if(isset($_GET['disburse'])){
$id=intval($_GET['id']);
$a=$conn->query("SELECT * FROM loan_applications WHERE id=$id")->fetch_assoc();
$st=strtoupper(trim($a['status'] ?? ''));
if($st=='APPROVED'){
$amount=floatval($a['requested_amount'] ?? 0);
$charges=0;
if(isset($a['processing_fee'])) $charges+=floatval($a['processing_fee']);
if(isset($a['insurance_fee'])) $charges+=floatval($a['insurance_fee']);
if(isset($a['total_charges'])) $charges=floatval($a['total_charges']);
$toGive=$amount-$charges;
$conn->query("UPDATE loan_applications SET status='DISBURSED' WHERE id=$id");
$msg="Disbursed Successfully - N".number_format($toGive)." given to customer.";
} else { $msg="Cannot disburse. Status is $st. Only APPROVED loans can be disbursed."; }
}
$rows=$conn->query("SELECT la.*, lp.product_name FROM loan_applications la LEFT JOIN loan_products lp ON la.loan_product_id=lp.id WHERE LOWER(la.status)='approved' ORDER BY la.id DESC");
?>
<!DOCTYPE html><html><head><meta name="viewport" content="width=device-width,initial-scale=1"><title>Disbursement</title>
<style>body{font-family:Arial;background:#f1f8e9;margin:0}.top{background:#1b5e20;color:#fff;padding:12px 20px}.wrap{padding:15px}.card{background:#fff;padding:15px;margin-bottom:12px;border-radius:8px;box-shadow:0 1px 4px #ccc}a.btn{display:inline-block;padding:8px 14px;border-radius:5px;color:#fff;text-decoration:none;background:green}</style>
</head>
<body><div class="top"><b>RIMA - Disbursement - You are: <?php echo $role; ?></b> | <a href="dashboard.php" style="color:#fff">Back</a></div>
<div class="wrap"><?php if($msg) echo "<p style='background:#fff;padding:10px'>$msg</p>"; ?>
<p>Showing only: <b>APPROVED</b> loans waiting to be disbursed.</p>
<?php if($rows->num_rows==0){ echo "<p>No APPROVED loans waiting for disbursement.</p>"; }
while($r=$rows->fetch_assoc()){
$amount=floatval($r['requested_amount'] ?? 0);
$monthly=floatval($r['monthly_repayment'] ?? $r['monthly_installment'] ?? 0);
if($monthly==0 && !empty($r['tenure_months']) && $amount>0){ $monthly=$amount/floatval($r['tenure_months']); }
$charges=0;
if(isset($r['processing_fee'])) $charges+=floatval($r['processing_fee']);
if(isset($r['insurance_fee'])) $charges+=floatval($r['insurance_fee']);
if(isset($r['total_charges'])) $charges=floatval($r['total_charges']);
$toGive=$amount-$charges;
echo "<div class='card'><b>".$r['application_ref']."</b> - ".$r['applicant_name']." (".$r['product_name'].")<br>";
echo "Status: <b>".$r['status']."</b> | Amount: N".number_format($amount)." | To Give Customer: N".number_format($toGive)." | Monthly: N".number_format($monthly)."<br><br>";
echo "<a class='btn' href='?disburse=1&id=".$r['id']."' onclick=\"return confirm('Disburse N".number_format($toGive)." to ".$r['applicant_name']."?')\">DISBURSE N".number_format($toGive)."</a>";
echo "</div>";
} ?>
</div></body></html>