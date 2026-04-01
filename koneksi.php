<?php
$conn = mysqli_connect("localhost", "root", "", "db_catering");

if (!$conn) {
    die("Koneksi DB gagal: " . mysqli_connect_error());
}
