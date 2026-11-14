<?php
require 'DiplomskiRadovi.php';

use Dom\HTMLDocument;

function curl($url) {
    $curl = curl_init($url);
    curl_setopt($curl, CURLOPT_FOLLOWLOCATION, 1);
    curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);

    $res = curl_exec($curl);

    curl_close($curl);

    return $res;
}

$html = curl('https://stup.ferit.hr/index.php/zavrsni-radovi/page/1');
$dom = HTMLDocument::createFromString($html);

foreach ($dom->querySelectorAll('article') as $article) {
    $naziv_rada = $article->querySelector('a')->textContent;
    $link_rada = $article->querySelector('a')->getAttribute('href');

    $matches = array();
    preg_match('/\d{11}/', $article->querySelector('img')->getAttribute('src'), $matches);

    $oib_tvrtke = $matches[0];
    
    $rad_html = curl($link_rada);
    $rad_dom = HTMLDocument::createFromString($rad_html);

    $tekst_rada = '';

    foreach ($rad_dom->querySelector('.post-content')->querySelectorAll('p') as $paragraph) {
        $tekst_rada = $tekst_rada . $paragraph->textContent . ' ';
    }

    $rad = new DiplomskiRadovi();
    $rad->create(array('naziv_rada' => $naziv_rada, 'tekst_rada' => $tekst_rada, 'link_rada' => $link_rada, 'oib_tvrtke' => $oib_tvrtke));

    // $rad->save();

    echo '<strong>' . $rad->naziv_rada . '</strong><br>';
    echo $rad->tekst_rada . '<br>';
    echo '<a href="' . $rad->link_rada . '">' . $rad->link_rada . '</a><br>';
    echo $rad->oib_tvrtke . '<br>';
    echo '<br>';
}
?>