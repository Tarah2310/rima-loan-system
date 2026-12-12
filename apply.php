<?php 
include 'config.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$msg = "";
if (isset($_POST['apply'])) {
    $name = $conn->real_escape_string($_POST['name']);
    $amt = floatval($_POST['amount']);
    $prod = intval($_POST['product']);
    $months = intval($_POST['months']);
    $p = $conn->query("SELECT * FROM loan_products WHERE id=$prod")->fetch_assoc();
    $rate = floatval($p['interest_rate']);
    $proc_rate = floatval($p['processing_fee_percent']);
    $interest = $amt * ($rate/100) * $months;
    $processing = $amt * ($proc_rate/100);
    $interest_amount = $interest;
    $total = $amt + $interest;
    $net = $amt - $processing;
    $monthly = $months > 0 ? $total / $months : $total;
    $ref = "RIMA".date("Ymd").$prod.str_pad(rand(0,9999),4,"0",STR_PAD_LEFT);
    $status = "pending";
    $app_date = date("Y-m-d");
    $stmt = $conn->prepare("INSERT INTO loan_applications (application_ref, applicant_name, loan_product_id, requested_amount, interest_amount, processing_fee_amount, net_disbursement, status, application_date, tenure_months, total_repayable, monthly_repayment) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");
    $stmt->bind_param("ssidddsssidd", $ref, $name, $prod, $amt, $interest_amount, $processing, $net, $status, $app_date, $months, $total, $monthly);
    if ($stmt->execute()) {
        $msg = "Application Submitted! Ref: $ref | Approved: N".number_format($amt,2)." | Processing Deducted: N".number_format($processing,2)." | NET TO RECEIVE: N".number_format($net,2)." | Total to Repay: N".number_format($total,2)." | Monthly: N".number_format($monthly,2);
    } else {
        $msg = "Error: ".$stmt->error;
    }
}
$prods = $conn->query("SELECT * FROM loan_products");
?>
<html><head><title>New Loan Application - RIMA MFB</title></head>
<body style="font-family:Arial;max-width:600px;margin:20px auto;padding:20px">
<h2>New Loan Application</h2>
<?php if($msg) echo "<p style='color:green;font-weight:bold'>$msg</p>"; ?>
<form method="POST">
<label>Applicant Full Name</label><br>
<input type="text" name="name" required style="width:100%;padding:10px"><br><br>
<label>Loan Product</label><br>
<select name="product" required style="width:100%;padding:10px">
<?php while($r = $prods->fetch_assoc()){ ?>
<option value="<?php echo $r['id']; ?>"><?php echo $r['product_name']; ?> - Int: <?php echo $r['interest_rate']; ?>% | Proc: <?php echo $r['processing_fee_percent']; ?>%</option>
<?php } ?>
</select><br><br>
<label>Amount e.g. 100000</label><br>
<input type="number" name="amount" required style="width:100%;padding:10px"><br><br>
<label>Months</label><br>
<input type="number" name="months" required style="width:100%;padding:10px"><br><br>
<button type="submit" name="apply" style="width:100%;padding:12px;background:#006633;color:white;border:none">SUBMIT APPLICATION</button>
</form>
<br><a href="dashboard.php">Back to Dashboard</a>
</body></html>