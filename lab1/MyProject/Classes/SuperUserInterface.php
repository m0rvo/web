<?php

declare(strict_types=1);

namespace MyProject\Classes;

/**
 * Интерфейс для получения данных суперпользователя.
 */
interface SuperUserInterface
{
    /**
     * Возвращает свойства объекта в виде ассоциативного массива.
     *
     * @return array<string, mixed>
     */
    public function getInfo(): array;
}
