<?php include 'config.php';
if(!isset($_SESSION['user_id'])){ header("Location: index.php"); exit(); }
$role=strtolower(trim($_SESSION['role'])); $uid=$_SESSION['user_id']; $msg="";

if(isset($_GET['approve']) || isset($_GET['reject'])){
$id=intval($_GET['id']); $isApprove=isset($_GET['approve']);
$a=$conn->query("SELECT * FROM loan_applications WHERE id=$id")->fetch_assoc();
$st=strtoupper(trim($a['status'])); $ok=false; $new="";

if(in_array($role,['officer','credit_officer']) && $st=='PENDING'){ $new='PENDING_HOP'; $ok=true; }
if(in_array($role,['hop','head_of_operations','head_operations']) && $st=='PENDING_HOP'){ $new='PENDING_MD'; $ok=true; }
if(in_array($role,['md','managing_director']) && $st=='PENDING_MD'){ $new='APPROVED'; $ok=true; }

if($ok){
if($isApprove){
$conn->query("UPDATE loan_applications SET status='$new' WHERE id=$id");
$act="APPROVED_TO_".$new;
}else{
$conn->query("UPDATE loan_applications SET status='REJECTED' WHERE id=$id");
$act="REJECTED"; $new="REJECTED";
}
$conn->query("INSERT INTO approval_logs (loan_application_id, approved_by, role, action, comments) VALUES ($id,$uid,'$role','$act','Moved from $st to $new')");
$msg="Success! Moved from $st to $new and saved to Audit Trail.";
} else { $msg="You cannot approve this. Wrong role or wrong stage. Your role: $role. Status: $st"; }
}

// Only show loans for YOUR stage - case-insensitive
if(in_array($role,['officer','credit_officer'])){ $filter="PENDING"; }
elseif(in_array($role,['hop','head_of_operations','head_operations'])){ $filter="PENDING_HOP"; }
elseif(in_array($role,['md','managing_director'])){ $filter="PENDING_MD"; }
else { $filter="PENDING"; }

$rows=$conn->query("SELECT la.*, lp.product_name FROM loan_applications la LEFT JOIN loan_products lp ON la.loan_product_id=lp.id WHERE LOWER(la.status)=LOWER('$filter') ORDER BY la.id DESC");
?>
<!DOCTYPE html><html><head><meta name="viewport" content="width=device-width,initial-scale=1"><title>Approvals</title>
<style>body{font-family:Arial;background:#f1f8e9;margin:0}.top{background:#1b5e20;color:#fff;padding:12px 20px}.wrap{padding:15px}.card{background:#fff;padding:15px;margin-bottom:12px;border-radius:8px;box-shadow:0 1px 4px #ccc}a.btn{display:inline-block;padding:8px 14px;border-radius:5px;color:#fff;text-decoration:none;margin-right:8px}.approve{background:green}.reject{background:#c62828}</style>
</head>
<body><div class="top"><b>RIMA - Approvals - You are: <?php echo $role; ?></b> | <a href="dashboard.php" style="color:#fff">Back</a></div>
<div class="wrap"><?php if($msg) echo "<p style='background:#fff;padding:10px'>$msg</p>"; ?>
<p>Flow: PENDING (Officer) -> PENDING_HOP (HOP) -> PENDING_MD (MD) -> APPROVED</p>
<p>Showing only: <b><?php echo $filter; ?></b> loans for your role.</p>
<?php if($rows->num_rows==0){ echo "<p>No loans waiting for you at this stage.</p>"; }
while($r=$rows->fetch_assoc()){
$monthly = $r['monthly_repayment'] ?? $r['monthly_installment'] ?? 0;
$tenure = $r['tenure_months'] ?? $r['duration_months'] ?? $r['tenure'] ?? $r['duration'] ?? $r['loan_duration'] ?? $r['months'] ?? $r['period_months'] ?? 0;
if(empty($monthly) && !empty($r['requested_amount']) && !empty($tenure)){ $monthly = $r['requested_amount'] / $tenure; }
echo "<div class='card'><b>".$r['application_ref']."</b> - ".$r['applicant_name']." (".$r['product_name'].")<br>";
echo "Status: <b>".$r['status']."</b> | Amount: N".number_format($r['requested_amount'] ?? 0)." | Monthly: N".number_format($monthly)."<br><br>";
echo "<a class='btn approve' href='?approve=1&id=".$r['id']."'>APPROVE</a> ";
echo "<a class='btn reject' href='?reject=1&id=".$r['id']."' onclick=\"return confirm('Reject this loan?')\">REJECT</a>";
echo "</div>";
} ?>
</div></body></html>