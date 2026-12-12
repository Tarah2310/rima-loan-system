<?php include 'config.php';
if(!isset($_SESSION['user_id'])){ header("Location: index.php"); exit(); }
$role=$_SESSION['role']; $uid=$_SESSION['user_id']; $uname=$_SESSION['username'];
$msg="";
if(isset($_GET['approve']) && isset($_GET['id'])){
  $id=intval($_GET['id']); $app=$conn->query("SELECT * FROM loan_applications WHERE id=$id")->fetch_assoc();
  if($role=='officer' && $app['status']=='PENDING_OFFICER'){ $conn->query("UPDATE loan_applications SET status='PENDING_HOP', officer_approved_by=$uid, officer_approved_at=NOW() WHERE id=$id"); log_audit($conn,$uid,$uname,"Officer approved {$app['application_ref']}"); $msg="Officer Approved - Sent to Head of Operations"; }
  elseif($role=='hop' && $app['status']=='PENDING_HOP'){ $conn->query("UPDATE loan_applications SET status='PENDING_MD', hop_approved_by=$uid, hop_approved_at=NOW() WHERE id=$id"); log_audit($conn,$uid,$uname,"HOP approved {$app['application_ref']}"); $msg="HOP Approved - Sent to MD"; }
  elseif($role=='md' && $app['status']=='PENDING_MD'){ $conn->query("UPDATE loan_applications SET status='APPROVED', md_approved_by=$uid, md_approved_at=NOW() WHERE id=$id"); log_audit($conn,$uid,$uname,"MD approved {$app['application_ref']}"); $msg="MD Approved - Ready for Disbursement"; }
  else $msg="You cannot approve this. Wrong role or wrong stage. Your role: $role, Status: {$app['status']}";
}
if(isset($_GET['reject']) && isset($_GET['id'])){
  $id=intval($_GET['id']); $conn->query("UPDATE loan_applications SET status='REJECTED' WHERE id=$id"); $msg="Rejected";
}
$rows=$conn->query("SELECT a.*, p.product_name FROM loan_applications a JOIN loan_products p ON a.loan_product_id=p.id ORDER BY a.id DESC");
?>
<!DOCTYPE html><html><head><meta name="viewport" content="width=device-width,initial-scale=1"><title>Approvals</title>
<style>body{font-family:Arial;background:#f1f8e9;margin:0}.top{background:#1b5e20;color:#fff;padding:12px 20px}.wrap{padding:15px}.card{background:#fff;padding:15px;border-radius:10px;margin-bottom:12px}.btn{display:inline-block;background:#1b5e20;color:#fff;padding:10px 15px;text-decoration:none;border-radius:6px;font-weight:bold}.red{background:#c62828}</style></head>
<body><div class="top"><b>RIMA - Approvals - You are: <?php echo $role; ?></b> | <a href="dashboard.php" style="color:#fff">Back</a></div>
<div class="wrap"><?php if($msg) echo "<p style='background:#e8f5e9;padding:10px'>$msg</p>"; ?>
<p><b>Flow:</b> PENDING_OFFICER (Officer approves) → PENDING_HOP (HOP approves) → PENDING_MD (MD approves) → APPROVED (Cashier disburses)</p>
<?php while($r=$rows->fetch_assoc()){ ?>
<div class="card"><b><?php echo $r['application_ref']; ?> - <?php echo $r['applicant_name']; ?></b> (<?php echo $r['product_name']; ?>)<br>
Amount: N<?php echo number_format($r['requested_amount']); ?> | Net: N<?php echo number_format($r['net_disbursement']); ?> | Monthly: N<?php echo number_format($r['monthly_repayment']); ?><br>
<b>Status: <?php echo $r['status']; ?></b><br><br>
<a class="btn" href="approvals.php?approve=1&id=<?php echo $r['id']; ?>">APPROVE</a> &nbsp; <a class="btn red" href="approvals.php?reject=1&id=<?php echo $r['id']; ?>">REJECT</a>
</div><?php } ?>
</body></html>