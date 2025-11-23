<?php
$password = "223611111"; //pasword diisi disini

// proses enskripsi password
$password_hash = password_hash ($password, PASSWORD_DEFAULT);
// menampilkan password_hash
echo $password_hash;