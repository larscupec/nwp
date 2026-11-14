<?php
require 'iRadovi.php';

class DiplomskiRadovi implements iRadovi {
    public $naziv_rada;
    public $tekst_rada;
    public $link_rada;
    public $oib_tvrtke;

    function __construct($naziv_rada = '', $tekst_rada = '', $link_rada = '', $oib_tvrtke = '') {
        $this->naziv_rada = $naziv_rada;
        $this->tekst_rada = $tekst_rada;
        $this->link_rada = $link_rada;
        $this->oib_tvrtke = $oib_tvrtke;
    }

    function create($data) {
        self::__construct($data['naziv_rada'], $data['tekst_rada'], $data['link_rada'], $data['oib_tvrtke']);
    }

    function save() {
        $pdo = new PDO('mysql:dbname=radovi;host=localhost', 'root', '');
        $q = 'INSERT INTO diplomski_radovi (naziv_rada, tekst_rada, link_rada, oib_tvrtke) VALUES (:naziv_rada, :tekst_rada, :link_rada, :oib_tvrtke)';
        $stmt = $pdo->prepare($q);
        $stmt->execute(array(':naziv_rada' => $this->naziv_rada, ':tekst_rada' => $this->tekst_rada, ':link_rada' => $this->link_rada, ':oib_tvrtke' => $this->oib_tvrtke));
    }
    
    function read() {
        return array('naziv_rada' => $this->naziv_rada, 'tekst_rada' => $this->tekst_rada, 'link_rada' => $this->link_rada, 'oib_tvrtke' => $this->oib_tvrtke);
    }
}
?>