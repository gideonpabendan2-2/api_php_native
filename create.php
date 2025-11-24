<?php

$password ="223611170"; //passwprd di isi di sini
//proses enskripsi password
$password_hash = password_hash($password, PASSWORD_DEFAULT);
echo $password_hash;
