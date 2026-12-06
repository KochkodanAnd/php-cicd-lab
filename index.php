<?php

declare(strict_types=1);

namespace App;

use App\Core\Database;
use App\Core\EntityFactory;
use App\Services\ConsoleLogger;
use App\Services\EntityService;
use App\Tasks\Book;
use App\Tasks\Category;
use App\Tasks\DepartmentHead;
use App\Tasks\Triangle;

require_once __DIR__.'/vendor/autoload.php';

$db = Database::getInstance();
echo 'Один екземпляр БД: ', $db === Database::getInstance() ? 'так' : 'ні', PHP_EOL;
$product = EntityFactory::createEntity('product', [101, '2026-12-05', 'Кабель Cat6', 'CAT6-305']);
$supplier = EntityFactory::createEntity('supplier', [12, '2026-12-05', 'Постачальник А', 'stock@example.com']);
echo $product->exportToJson(), PHP_EOL;
$service = new EntityService(new ConsoleLogger);
$service->register($product);
$service->register($supplier);

$category = new Category(1, 'Програмування');
$category->addBook(new Book(7, 'Основи PHP', ['А. Автор'], 2025));
echo 'Пошук PHP: ', $category->searchBook('php')[0]->title, PHP_EOL;
$category->removeBook(7);
echo 'Знайдено після видалення: ', count($category->searchBook('php')), PHP_EOL;
echo (new DepartmentHead('Ірина'))->getRoleDetails(), PHP_EOL;
$triangle = new Triangle(3, 4, 5);
echo 'Трикутник 3, 4, 5: P = ', $triangle->perimeter(), ', S = ', $triangle->area(), PHP_EOL;
