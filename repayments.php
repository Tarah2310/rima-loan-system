<?php include 'config.php';
if(!isset($_SESSION['user_id'])){ header("Location: index.php"); exit(); }
$role=strtolower(trim($_SESSION['role'])); $msg="";
if(isset($_POST['pay'])){
$id=intval($_POST['loan_id']); $amt=floatval($_POST['amount']);
$a=$conn->query("SELECT * FROM loan_applications WHERE id=$id")->fetch_assoc();
$total=floatval($a['total_repayable'] ?? $a['total_to_repay'] ?? $a['total_amount'] ?? 0);
if($total==0){ $total=floatval($a['requested_amount'] ?? 0) + floatval($a['interest_amount'] ?? 0); if($total==0) $total=floatval($a['requested_amount'] ?? 0); }
$paid=floatval($a['paid_amount'] ?? $a['amount_paid'] ?? 0);
$balance=$total-$paid;
if($amt>0 && $amt<=$balance){
$conn->query("UPDATE loan_applications SET paid_amount = paid_amount + $amt WHERE id=$id");
$msg="Payment of N".number_format($amt)." Recorded Successfully";
} else { $msg="Cannot pay N".number_format($amt).". Balance is N".number_format($balance); }
}
$rows=$conn->query("SELECT la.*, lp.product_name FROM loan_applications la LEFT JOIN loan_products lp ON la.loan_product_id=lp.id WHERE LOWER(la.status)='disbursed' ORDER BY la.id DESC");
?>
<!DOCTYPE html><html><head><meta name="viewport" content="width=device-width,initial-scale=1"><title>Repayments</title>
<style>body{font-family:Arial;background:#f1f8e9;margin:0}.top{background:#1b5e20;color:#fff;padding:12px 20px}.wrap{padding:15px}.card{background:#fff;padding:15px;margin-bottom:12px;border-radius:8px}input{width:100%;padding:10px;margin:8px 0;box-sizing:border-box}button{width:100%;padding:12px;background:green;color:#fff;border:0;border-radius:5px;font-weight:bold}</style>
</head>
<body><div class="top"><b>RIMA - Repayments (Cashier) | <a href="dashboard.php" style="color:#fff">Back</a></b></div>
<div class="wrap"><?php if($msg) echo "<p style='background:#fff;padding:10px'>$msg</p>"; ?>
<?php while($r=$rows->fetch_assoc()){
$principal=floatval($r['requested_amount'] ?? 0);
$total=floatval($r['total_repayable'] ?? $r['total_to_repay'] ?? $r['total_amount'] ?? 0);
if($total==0){ $total=$principal + floatval($r['interest_amount'] ?? 0); if($total==0) $total=$principal; }
$paid=floatval($r['paid_amount'] ?? $r['amount_paid'] ?? 0);
$balance=$total-$paid; if($balance<0) $balance=0;
echo "<div class='card'><b>".$r['application_ref']."</b> - ".$r['applicant_name']."<br>";
echo "Total to Repay: N".number_format($total)." | Paid: N".number_format($paid)." | Balance: N".number_format($balance)."<br>";
echo "<form method='POST'><input type='hidden' name='loan_id' value='".$r['id']."'><input type='number' name='amount' placeholder='Enter amount' max='".$balance."' required><button name='pay'>RECORD PAYMENT</button></form></div>";
} ?>
</div></body></html>