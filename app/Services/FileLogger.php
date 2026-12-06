<?php

declare(strict_types=1);

namespace App\Services;

use App\Interfaces\LoggerInterface;

final class FileLogger implements LoggerInterface
{
    public function __construct(private string $path) {}

    public function log(string $message): void
    {
        if (file_put_contents($this->path, $message.PHP_EOL, FILE_APPEND | LOCK_EX) === false) {
            throw new \RuntimeException('Cannot write log');
        }
    }
}
