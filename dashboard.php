<?php include 'config.php';
if(!isset($_SESSION['user_id'])){ header("Location: index.php"); exit(); }
$role=$_SESSION['role']; $uname=$_SESSION['username'];
$total=$conn->query("SELECT COUNT(*) as c FROM loan_applications")->fetch_assoc()['c'];
$pending=$conn->query("SELECT COUNT(*) as c FROM loan_applications WHERE status LIKE 'PENDING%'")->fetch_assoc()['c'];
$approved=$conn->query("SELECT COUNT(*) as c FROM loan_applications WHERE status IN ('APPROVED','DISBURSED')")->fetch_assoc()['c'];
$disbursed=$conn->query("SELECT COUNT(*) as c FROM loan_applications WHERE status='DISBURSED'")->fetch_assoc()['c'];
$paid=$conn->query("SELECT COALESCE(SUM(amount_paid),0) as t FROM repayments")->fetch_assoc()['t'];
?>
<!DOCTYPE html><html><head><meta name="viewport" content="width=device-width,initial-scale=1"><title>RIMA Dashboard</title>
<style>body{font-family:Arial;background:#f1f8e9;margin:0}.top{background:#1b5e20;color:#fff;padding:15px 20px;display:flex;justify-content:space-between}.wrap{padding:15px;display:grid;grid-template-columns:1fr 1fr;gap:12px}.box{background:#fff;padding:15px;border-radius:10px;text-align:center;box-shadow:0 2px 5px #ccc}.box b{font-size:28px;color:#1b5e20}.menu{padding:0 15px 15px;display:grid;grid-template-columns:1fr 1fr;gap:12px}.btn{display:block;background:#1b5e20;color:#fff;padding:18px;text-decoration:none;border-radius:10px;text-align:center;font-weight:bold;font-size:16px}.btn2{background:#2e7d32}.btn3{background:#1565c0}.btn4{background:#ef6c00}.btn5{background:#6a1b9a}.logout{background:#c62828;color:#fff;padding:8px 12px;border-radius:6px;text-decoration:none}</style></head>
<body><div class="top"><div><b>RIMA MICROFINANCE BANK</b><br><small>Welcome, <?php echo $uname; ?> (<?php echo $role; ?>)</small></div><a class="logout" href="logout.php">Logout</a></div>
<div class="wrap">
<div class="box"><b><?php echo $total; ?></b><br>Total Applications</div>
<div class="box"><b><?php echo $pending; ?></b><br>Pending Approvals</div>
<div class="box"><b><?php echo $approved; ?></b><br>Approved / Disbursed</div>
<div class="box"><b>N<?php echo number_format($paid); ?></b><br>Total Repaid</div>
</div>
<div class="menu">
<a class="btn" href="apply.php">📝 NEW LOAN APPLICATION</a>
<a class="btn btn2" href="approvals.php">✅ APPROVALS<br><small>Officer → HOP → MD</small></a>
<a class="btn btn3" href="disbursement.php">💵 DISBURSEMENT<br><small>Cashier</small></a>
<a class="btn btn4" href="repayments.php">💰 REPAYMENTS<br><small>Collect Monthly</small></a>
<a class="btn btn5" href="audit.php">📋 AUDIT TRAIL<br><small>Who Approved What</small></a>
<a class="btn" href="index.php">🔄 SWITCH USER</a>
</div>
<p style="text-align:center;color:#666">RIMA Loan System - Complete Flow: Apply → Approve → Disburse → Repay</p>
</body></html>