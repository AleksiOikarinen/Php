<?php
// Liitetään HTML-alkuosa
include "alku.html";

// Aloitetaan HTML-taulukko
echo "<table>";

// Tulostetaan ylärivi (*, 1–10)
echo "<tr>";
echo "<th>*</th>";
for ($i = 1; $i <= 10; $i++) {
    echo "<th>$i</th>";
}
echo "</tr>";

// Tulostetaan kertotaulun rivit
for ($rivi = 1; $rivi <= 10; $rivi++) {

    // Aloitetaan uusi rivi
    echo "<tr>";

    // Rivin ensimmäinen solu (1–10)
    echo "<th>$rivi</th>";

    //kertolaskut
    for ($sarake = 1; $sarake <= 10; $sarake++) {
        $tulos = $rivi * $sarake;
        echo "<td>$tulos</td>";
    }

    // Lopetetaan rivi
    echo "</tr>";
}

// Lopetettaa taulukn
echo "</table>";

include "loppu.html";
?>
