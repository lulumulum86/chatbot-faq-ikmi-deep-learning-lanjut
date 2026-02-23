<?php
include "koneksi.php";

$identifier = $_POST['identifier'];
$password = $_POST['password'];

$sql = "SELECT * FROM users 
WHERE (username='$identifier' OR email='$identifier') 
AND password='$password'";

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo json_encode($result->fetch_assoc());
} else {
    echo "gagal";
}
?>