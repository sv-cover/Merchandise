<?php

// haal de gegevens op 

$naam = $_POST['naam'];
$adres = $_POST['adres'];
$postcode = $_POST['pc'];
$woonplaats = $_POST['woonplaats'];
$mail = $_POST['email'];
$rekening = $_POST['rekening'];
$boxerv = $_POST['sizeBoxerV'];
$boxerm = $_POST['sizeBoxerM'];
$vestv = $_POST['sizeVestV'];
$vestm = $_POST['sizeVestM'];
$sjaal = $_POST['sizeSjaal'];
$mok = $_POST['sizeMok'];
$nummok = $_POST['numMok'];
$typepants = $_POST['joggingMV'];
$joggingbroek = $_POST['sizeJoggingbroek'];
$machtig = $_POST['machtig'];

// schrijf het bericht 
$bericht = "Best bestuur,

Er is op shitbestellen.nl een nieuwe bestelling binnen gekomen:
-----------
Naam:							".$naam."
Adres:							".$adres."
Postcode:						".$postcode."
Woonplaats:						".$woonplaats."
Mail:							".$mail."
Rekening:						".$rekening."
Boxer Vrouw (9 euro):			".$boxerv."
Boxer Man (9 euro):				".$boxerm."
Vest Vrouw (30 euro):			".$vestv."
Vest Man (30 euro):				".$vestm."
Joggingbroek (23 euro):			".$typepants." maat ".$joggingbroek."
Sjaal (11 euro):				".$sjaal."
Mok (3,50 euro):				".$mok.", ".$nummok." stuks
-----------

Heeft de persoon Cover gemachtigd??
Machtiging:                 ".$machtig."  --> (on betekend ja, leeg betekend nee)


Bedankt voor uw aandacht.

Shitbestellen.nl";

// en stuurt het op.
$to = "bestuur@svcover.nl";
$subject = "Nieuwe bestelling";
$headers = "From: shitbestellen.nl";
if(!mail($to, $subject, $bericht, $headers)){
  $klant_bericht = "storing, er is geen mail verstuurd.";
} else {
  $klant_bericht = "
  Beste ".$naam.",

  Bedankt voor je bestelling.
  Zodra je bestelde merchandise binnen is krijg je vanzelf bericht tenzij anders vermeld op de <a href=\"http://www.shitbestellen.nl/\">website</a>.

  Shitbestellen.nl";
}

// html

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">

<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
  <title>
  Coverkoop <?= date('Y'); ?>
  </title>
<link rel="stylesheet" href="inc/css/style.css" type="text/css" charset="utf-8" />
</head>

<body>
  <h1><a href="/"><img src="inc/pic/header3.jpg" alt="Coverkoop <?= date('Y'); ?>!"/></a></h1>
  <div id="wrapper">
    <div id="pagecontent">
      <h2>
      <?php
      echo(nl2br($klant_bericht));?>
      </h2>
    </div>
  </div>
</body>
</html>
