<?php
function perfectNumber($num) {
    if ($num <= 0) return false;
    $sum = 0;
    for ($i = 1; $i < $num; $i++) {
        if ($num % $i == 0) {
            $sum += $i;
        }
    }
    return $sum == $num;
}

function findPerfectNumber($array) {
    foreach ($array as $num) {
        if (perfectNumber($num)) {
            return $num;
        }
    }
    return null;
}

$array = [12, 6, 28, 15, 30];
echo findPerfectNumber($array); 
?>