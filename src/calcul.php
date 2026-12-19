<?php
function calculer($a, $b) {
    if (!is_numeric($a) || !is_numeric($b)) {
        return 0;
    }
    if ($a == $b) {
        return 0;
    }
    $resultat = $a + $b;
    return $resultat;
}
echo calculer(2, 3);

