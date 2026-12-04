<?php

declare(strict_types=1);

namespace MyProject\Classes;

/**
 * Класс обычного пользователя.
 */
class User extends AbstractUser
{
    public string $name;
    public string $login;
    private string $password;
    public static int $userCount = 0;

    /**
     * Инициализирует пользователя и увеличивает счётчик объектов User.
     */
    public function __construct(string $name, string $login, string $password)
    {
        $this->name = $name;
        $this->login = $login;
        $this->password = $password;

        if (static::class === self::class) {
            self::$userCount++;
        }
    }

    /**
     * Выводит информацию об обычном пользователе.
     */
    public function showInfo(): void
    {
        echo "Имя: {$this->name}, логин: {$this->login}<br>" . PHP_EOL;
    }

    /**
     * Выводит сообщение при удалении объекта.
     */
    public function __destruct()
    {
        echo "Пользователь {$this->login} удален.<br>" . PHP_EOL;
    }
}
