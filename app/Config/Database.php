<?php

declare(strict_types=1);

namespace App\Config;

final readonly class Database
{
    public const string HOST = '127.0.0.1';
    public const string PORT = '3306';
    public const string NAME = 'db_inventaris';
    public const string USER = 'root';
    public const string PASS = '';
    public const string CHARSET = 'utf8mb4';
}