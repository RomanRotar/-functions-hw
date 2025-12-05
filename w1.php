<?php
function alphabeticalOrder($str) {
    $chars = str_split($str);
    sort($chars);
    return implode('', $chars);
}

echo alphabeticalOrder('alphabetical'); 
?>