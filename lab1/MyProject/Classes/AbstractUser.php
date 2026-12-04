<?php

declare(strict_types=1);

namespace MyProject\Classes;

/**
 * Абстрактный базовый класс пользователя.
 */
abstract class AbstractUser
{
    /**
     * Выводит информацию о пользователе.
     */
    abstract public function showInfo(): void;
}
