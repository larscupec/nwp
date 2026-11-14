<?php
$xml = simplexml_load_file('LV2.xml');

if (isset($_GET['id'])) {
    $id = $_GET['id'];
}
else {
    $id = 1;
}

foreach ($xml->record as $record) {
    if ($record->id == $id) {
        echo "<img src=\"$record->slika\">";
        echo "<h1>$record->ime $record->prezime</h1>";
        echo "<p>Email: <a href=\"mailto:$record->email\">$record->email</a></p>";
        echo "<p>$record->zivotopis</p>";
        break;
    }
}

// Source - https://stackoverflow.com/a/35438811
// Posted by PhotonFalcon
// Retrieved 2026-11-14, License - CC BY-SA 3.0

function clamp($current, $min, $max) {
    return max($min, min($max, $current));
}

$next_id = clamp($id + 1, 1, 100);
$prev_id = clamp($id - 1, 1, 100);

echo "<form method=\"get\"><input type=\"hidden\" name=\"id\" value=\"$prev_id\"><button type=\"submit\">Previous</button></form>";
echo "<form method=\"get\"><input type=\"hidden\" name=\"id\" value=\"$next_id\"><button type=\"submit\">Next</button></form>";
?>