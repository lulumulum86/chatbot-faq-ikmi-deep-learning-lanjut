<?php

$conn = new mysqli("localhost", "root", "", "chatbot_ikmi");

if ($conn->connect_error) {

    die("Koneksi gagal");

}

?>