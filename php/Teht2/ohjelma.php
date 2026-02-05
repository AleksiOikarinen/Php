<?php
// header
include "alku.html";

// lukutaulukko
$luvut = array(3, 7, 12, 5, 9);

// summaus
$summa = 0;

// Käy taulukon alkiot läpi
foreach ($luvut as $luku) {
    // alkio
    echo "Alkion arvo: $luku <br>";

    // Lisätään summaan
    $summa += $luku;
}

// Tulostetaa summan
echo "<br>Alkioiden summa on: $summa";

// footer
include "loppu.html";
?>
