<?php
include "alku.html";

$lampotila = 18;

if ($lampotila < 0) {
    echo "Ulkona on pakkasta.";
}
elseif ($lampotila >= 0 && $lampotila < 5) {
    echo "Ulkona on kolea sää.";
}
elseif ($lampotila >= 5 && $lampotila < 15) {
    echo "Ulkona on tyypillinen kesäsää.";
}
elseif ($lampotila >= 15 && $lampotila < 20) {
    echo "Ulkona on melko lämmin.";
}
elseif ($lampotila >= 20 && $lampotila < 25) {
    echo "Ulkona on kaunis kesäilma.";
}
else {
    echo "Ulkona on helle.";
}

include "loppu.html";
?>
