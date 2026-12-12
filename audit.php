<?php include 'config.php';
if(!isset($_SESSION['user_id'])){ header("Location: index.php"); exit(); }
$rows=$conn->query("SELECT al.*, a.application_ref, u.username FROM approval_logs al JOIN loan_applications a ON al.loan_application_id=a.id JOIN users u ON al.approved_by=u.id ORDER BY al.id DESC");
?>
<!DOCTYPE html><html><head><meta name="viewport" content="width=device-width,initial-scale=1"><title>Audit</title>
<style>body{font-family:Arial;background:#f1f8e9;margin:0}.top{background:#1b5e20;color:#fff;padding:12px 20px}.wrap{padding:15px}.card{background:#fff;padding:12px;border-radius:10px;margin-bottom:10px}</style></head>
<body><div class="top"><b>RIMA - Audit Trail</b> | <a href="dashboard.php" style="color:#fff">Back</a></div><div class="wrap">
<?php while($r=$rows->fetch_assoc()){ echo "<div class='card'><b>".$r['application_ref']."</b> - ".$r['action']." by <b>".$r['username']."</b> (".$r['role'].")<br><small>".$r['created_at']." - ".$r['comments']."</small></div>"; } ?>
</div></body></html>