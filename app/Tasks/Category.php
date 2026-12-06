<?php

declare(strict_types=1);

namespace App\Tasks;

final class Category
{
    private array $books = [];

    public function __construct(public readonly int $category_id, public readonly string $name) {}

    public function addBook(Book $book): void
    {
        $this->books[$book->id] = $book;
    }

    public function removeBook(int $id): void
    {
        unset($this->books[$id]);
    }

    public function searchBook(string $title): array
    {
        return array_values(array_filter($this->books, fn (Book $book) => mb_stripos($book->title, $title) !== false));
    }
}
