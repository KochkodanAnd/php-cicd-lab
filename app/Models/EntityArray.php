<?php

$categories = [
    'Electronics',
    'Tools',
    'Furniture',
    'Clothing',
    'Accessories',
];

sort($categories);

$product = [
    'id' => 1,
    'name' => 'Laptop',
    'sku' => 'WH-001',
    'price' => 850.50,
    'categoryId' => 1,
];

echo '<h2>Task 1. Product categories</h2>';
echo '<ul>';

foreach ($categories as $category) {
    echo '<li>'.$category.'</li>';
}

echo '</ul>';

echo '<h2>Product information</h2>';
echo '<ul>';

foreach ($product as $key => $value) {
    echo '<li>'.$key.': '.$value.'</li>';
}

echo '</ul>';
