<?php
$db_name = 'datoteke';
$table = 'datoteke';

$filename = $_FILES['file']['name'];
$file_type = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

if($file_type != 'jpg' && $file_type != 'jpeg' && $file_type != 'png' && $file_type != 'pdf') {
    die('<p>Sorry, only JPG, PNG & PDF files are allowed.</p><a href="index.html">Natrag</a>');
}

$encryption_key = md5('jed4n j4k0 v3l1k1 kljuc');
$data = file_get_contents($_FILES['file']['tmp_name']);
$cipher = "AES-128-CTR";
$iv_length = openssl_cipher_iv_length($cipher);
$options = 0;
$encryption_iv = random_bytes($iv_length);

$data = openssl_encrypt($data, $cipher, $encryption_key, $options, $encryption_iv);

$pdo = new PDO("mysql:dbname=$db_name;host=localhost", 'root', '');
$q = "INSERT INTO $table (podaci, iv, naziv) VALUES (:podaci, :iv, :naziv)";
$stmt = $pdo->prepare($q);
$stmt->execute(array(':podaci' => $data, ':iv' => $encryption_iv, ':naziv' => $filename));

echo '<p>The file ' . htmlspecialchars($filename) . ' has been uploaded.</p><a href="downloads.php">Downloads</a>';
?>