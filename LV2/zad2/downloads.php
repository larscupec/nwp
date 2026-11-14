<?php
$db_name = 'datoteke';
$table = 'datoteke';

$dbc = @mysqli_connect('localhost', 'root', '', $db_name) OR die("<p>Ne možemo se spojiti na bazu $db_name.</p>");
$q = "SELECT * FROM $table";
$r = mysqli_query($dbc, $q);

$decryption_key = md5('jed4n j4k0 v3l1k1 kljuc');
$cipher = "AES-128-CTR";
$options = 0;

while ($row = mysqli_fetch_array($r, MYSQLI_ASSOC)) {
    $data = $row['podaci'];
    $decryption_iv = $row['iv'];
    $filename = $row['naziv'];

    $newname = 'files/' . $filename;

    if (!file_exists($newname)) {
        $data = openssl_decrypt($data, $cipher, $decryption_key, $options, $decryption_iv);
        file_put_contents($newname, $data);
    }

    echo "<p><a href=\"$newname\">$filename</a></p>";
}
?>  