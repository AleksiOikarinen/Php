<?php
include "alku.html";

$nimet = array("Kalle", "Kaljami", "Pelle", "Peljami", "Ville", "Viljami");

echo "<h2>For</h2>";

// for lause
for ($i = 0; $i < count($nimet); $i++) {
    echo $nimet[$i] . "<br>";
}

echo "<h2>While</h2>";

// while lause
$i = 0;
while ($i < count($nimet)) {
    echo $nimet[$i] . "<br>";
    $i++;
}

echo "<h2>Do-while</h2>";

// do-while lause
$i = 0;
do {
    echo $nimet[$i] . "<br>";
    $i++;
} while ($i < count($nimet));


// Osa 2

// indeksit ovat merkkijonona
$nimet2 = array(
    "yksi"   => "Kalle",
    "kaksi"  => "Kaljami",
    "kolme"  => "Pelle",
    "nelja"  => "Peljami",
    "viisi"  => "Ville",
    "kuusi"  => "Viljami"
);

echo "<h2>Foreach (Arvot)</h2>";

// tulostetaan vain arvot
foreach ($nimet2 as $arvo) {
    echo $arvo . "<br>";
}

echo "<h2>Foreach (Molemmat)</h2>";

// foreach-toistolause: tulostetaan indeksit ja arvot
foreach ($nimet2 as $indeksi => $arvo) {
    echo "Indeksi: $indeksi, Arvo: $arvo <br>";
}

include "loppu.html";
?>
