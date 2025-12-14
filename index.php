<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\BankAccount;
use App\Exceptions\InvalidAmountException;
use App\Exceptions\InsufficientFundsException;

try {
    // Начальный баланс 1000
    $account = new BankAccount(1000);
    echo "Начальный баланс: " . $account->getBalance() . PHP_EOL;

    // Попытка внести 500
    $account->deposit(500);
    echo "Баланс после депозита: " . $account->getBalance() . PHP_EOL;

    // Попытка снять 200
    $account->withdraw(200);
    echo "Баланс после снятия 200: " . $account->getBalance() . PHP_EOL;

    // Попытка снять сумму больше баланса - сгенерирует исключение
    $account->withdraw(1500);

} catch (InvalidAmountException $e) {
    echo "Ошибка суммы: " . $e->getMessage() . PHP_EOL;
} catch (InsufficientFundsException $e) {
    echo "Ошибка средств: " . $e->getMessage() . PHP_EOL;
} catch (Exception $e) {
    echo "Другая ошибка: " . $e->getMessage() . PHP_EOL;
}