<?php
$conn = mysqli_connect("localhost", "root", "", "testdb");
if (!$conn) {
    die("Koneksi gagal");
}
