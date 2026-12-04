<?php

declare(strict_types=1);

namespace MyProject\Classes;

/**
 * Класс суперпользователя, расширяющий класс User.
 */
class SuperUser extends User implements SuperUserInterface
{
    public string $role;
    public static int $superUserCount = 0;

    /**
     * Инициализирует суперпользователя и увеличивает счётчик объектов SuperUser.
     */
    public function __construct(string $name, string $login, string $password, string $role)
    {
        parent::__construct($name, $login, $password);
        $this->role = $role;
        self::$superUserCount++;
    }

    /**
     * Выводит информацию о суперпользователе.
     */
    public function showInfo(): void
    {
        echo "Имя: {$this->name}, логин: {$this->login}, роль: {$this->role}<br>" . PHP_EOL;
    }

    /**
     * Возвращает свойства суперпользователя в виде ассоциативного массива.
     *
     * @return array<string, mixed>
     */
    public function getInfo(): array
    {
        return [
            'name' => $this->name,
            'login' => $this->login,
            'role' => $this->role,
        ];
    }
}
