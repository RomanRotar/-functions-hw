<?php
mb_internal_encoding("UTF-8");

function mostRecent($text) {
    $text = mb_substr($text, 0, 1000, 'UTF-8');
    $text_lower = mb_strtolower($text, 'UTF-8');

    $words = preg_split('/[\s.,!?;:()"\-\–]+/u', $text_lower);

    $counts = [];
    foreach ($words as $word) {
        if ($word !== '') {
            if (!isset($counts[$word])) {
                $counts[$word] = 0;
            }
            $counts[$word]++;
        }
    }

    if (empty($counts)) {
        return "Нет подходящих слов";
    }

    $maxCount = 0;
    $mostFrequentWord = '';

    foreach ($counts as $word => $count) {
        if ($count > $maxCount) {
            $maxCount = $count;
            $mostFrequentWord = $word;
        }
    }

    return $mostFrequentWord;
}

header('Content-Type: text/html; charset=UTF-8');

$text = "Анонимные функции позволяют передавать в качестве параметров функции другие функции или присваивать их переменным.";
echo mostRecent($text);
?>