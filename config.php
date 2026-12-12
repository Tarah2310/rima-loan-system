<?php session_start();
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "rima_mfb";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
function log_audit($conn, $loan_id, $action, $user_id = null) {
    if (!$conn || !$loan_id) return;
    $loan_id = (int)$loan_id;
    $action = $conn->real_escape_string($action);
    @$conn->query("INSERT INTO approval_logs (loan_application_id, action, created_at) VALUES ($loan_id, '$action', NOW())");
}
?>