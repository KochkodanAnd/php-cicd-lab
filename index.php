<?php

declare(strict_types=1);
use Faker\Factory;

require_once __DIR__.'/vendor/autoload.php';
require_once __DIR__.'/app/Services/EntityService.php';

echo '<h1>Warehouse System - Laboratory Work 3</h1>';
echo '<p>Andrii Kochkodan | KN-41 | Variant 4</p>';
echo '<hr>';

require_once __DIR__.'/app/Models/EntityArray.php';

echo '<hr>';
echo '<h2>Task 2. Strictly typed functions</h2>';

$price = 850.50;
$quantity = 3;

echo '<p>Price: '.$price.'</p>';
echo '<p>Quantity: '.$quantity.'</p>';
echo '<p>Total: '.calculateTotal($price, $quantity).'</p>';

echo '<hr>';
echo '<h2>Task 3. Faker and anonymous functions</h2>';

$faker = Factory::create();
$prices = [];

for ($i = 0; $i < 10; $i++) {
    $prices[] = $faker->numberBetween(100, 1500);
}

$minThreshold = 500;

$filtered = array_filter($prices, function ($price) use ($minThreshold) {
    return $price > $minThreshold;
});

echo '<p>Generated prices: '.implode(', ', $prices).'</p>';
echo '<p>Minimum threshold: '.$minThreshold.'</p>';
echo '<p>Filtered prices: '.implode(', ', $filtered).'</p>';

echo '<hr>';
echo '<h2>Task 4. Exception handling</h2>';

try {
    echo applyDiscount(1000, 150);
} catch (Exception $e) {
    echo '<p>Error: '.$e->getMessage().'</p>';
} finally {
    echo '<p>Calculation attempt completed.</p>';
}
require_once __DIR__.'/app/Services/DataProcessor.php';

echo '<hr>';
echo '<h2>Task 5. Individual tasks - Variant 4</h2>';

echo '<h3>5.1. Minimum digit</h3>';

$number = 1234076;

echo '<p>Number: '.$number.'</p>';
echo '<p>Minimum digit: '.findMinDigit($number).'</p>';

echo '<h3>5.2. Find substring</h3>';

$text = 'Warehouse management system';
$substring = 'management';

echo '<p>Text: '.$text.'</p>';
echo '<p>Substring: '.$substring.'</p>';
echo '<p>Result: '.findSubstring($text, $substring).'</p>';

echo '<h3>5.3. Count words with even length</h3>';

$text = 'Stock warehouse tools laptop';

echo '<p>Text: '.$text.'</p>';
echo '<p>Result: '.countEvenWords($text).'</p>';
