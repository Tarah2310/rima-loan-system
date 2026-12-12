<?php 
include 'config.php';
$users=[
 ['admin','admin123','admin','System Admin'],
 ['officer','officer123','credit_officer','Credit Officer'],
 ['hop','hop123','head_operations','Head of Operations'],
 ['md','md123','md','Managing Director'],
 ['cashier','cashier123','cashier','Cashier'],
];
foreach($users as $u){
 $h=password_hash($u[1],PASSWORD_DEFAULT);
 $conn->query("INSERT INTO users (username,password_hash,role,full_name) VALUES ('$u[0]','$h','$u[2]','$u[3]') ON DUPLICATE KEY UPDATE password_hash='$h'");
}
echo "Users Created! Delete setup.php now. <a href='index.php'>Go to Login</a>";
?>