<?php

declare(strict_types=1);

use MyProject\Classes\SuperUser;
use MyProject\Classes\User;

spl_autoload_register(static function (string $class): void {
    $prefix = 'MyProject\\Classes\\';
    $baseDir = __DIR__ . '/MyProject/Classes/';

    if (!str_starts_with($class, $prefix)) {
        return;
    }

    $relativeClass = substr($class, strlen($prefix));
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

$user1 = new User('Иван Иванов', 'ivan', 'pass123');
$user2 = new User('Анна Смирнова', 'anna', 'pass456');
$user3 = new User('Пётр Петров', 'petr', 'pass789');

$user1->showInfo();
$user2->showInfo();
$user3->showInfo();

$user = new SuperUser('Админ Системы', 'admin', 'rootpass', 'administrator');
$user->showInfo();

echo '<pre>';
print_r($user->getInfo());
echo '</pre>';

echo 'Всего обычных пользователей: ' . User::$userCount . '<br>' . PHP_EOL;
echo 'Всего супер-пользователей: ' . SuperUser::$superUserCount . '<br>' . PHP_EOL;
