<?php

declare(strict_types=1);

function findMinDigit(int $number): int
{
    $digits = str_split((string) $number);

    return min(array_map('intval', $digits));
}

function findSubstring(string $text, string $substring): string
{
    $position = mb_strpos($text, $substring);

    if ($position === false) {
        return 'Substring not found';
    }

    return mb_substr($text, $position, mb_strlen($substring));
}

function countEvenWords(string $text): int
{
    $words = preg_split('/\s+/u', trim($text), -1, PREG_SPLIT_NO_EMPTY);

    $count = 0;

    foreach ($words as $word) {
        if (mb_strlen($word) % 2 === 0) {
            $count++;
        }
    }

    return $count;
}
