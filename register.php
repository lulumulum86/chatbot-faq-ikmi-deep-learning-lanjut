<?php

include "koneksi.php";

$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];

$sql = "INSERT INTO users (username, email, password, role, status)
VALUES ('$username','$email','$password','user','Active')";

if ($conn->query($sql)) {

echo "sukses";

} else {

echo "gagal";

}

?>