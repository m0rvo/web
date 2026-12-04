<?php
namespace Factory\Models;

class Users extends Collection
{
    public function __construct(public ?array $users = null)
    {
        $users ??= [
            new User(
                 'dmitry.koterov@gmail.com',
                 'password',
                 'Дмитрий',
                 'Котеров'),
            new User(
                 'igorsimdyanov@gmail.com',
                 'password',
                 'Игорь',
                 'Симдянов'),
            new User(
                 'ivan.ivanov@example.com',
                 'password',
                 'Иван',
                 'Иванов'),
            new User(
                 'anna.smirnova@example.com',
                 'password',
                 'Анна',
                 'Смирнова'),
            new User(
                 'petr.petrov@example.com',
                 'password',
                 'Пётр',
                 'Петров')
        ];
        parent::__construct($users);
    }
}