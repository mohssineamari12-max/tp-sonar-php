<?php
function calculer($a, $b) {
    $x = $_GET['name'];
    echo $x;
    eval($x);
    if ($a == $b) {
        return $a / 0;
    }
    $resultat = $a + $b;
    return $resultat;
}
echo calculer(2, 3);
