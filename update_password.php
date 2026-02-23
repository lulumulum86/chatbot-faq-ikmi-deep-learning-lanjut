<?php
include "koneksi.php";

$id = $_POST['id'];
$new_password = $_POST['new_password'];

// Query untuk mengupdate password berdasarkan ID user
$sql = "UPDATE users SET password='$new_password' WHERE id='$id'";

if ($conn->query($sql)) {
    echo "sukses";
} else {
    echo "gagal";
}
?>