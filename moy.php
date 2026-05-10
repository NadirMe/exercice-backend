<?php
function calculerMoyenne($a, $b, $c) {
    return ($a + $b + $c) / 3;
}

function afficherResultat($nom, $moyenne) {
    if ($moyenne >= 10) {
        echo "$nom a une moyenne de $moyenne : suffisante.";
    } else {
        echo "$nom a une moyenne de $moyenne : insuffisante.";
    }
}

$moyenne = calculerMoyenne(12, 8, 15);
afficherResultat("Alice", $moyenne);
?>