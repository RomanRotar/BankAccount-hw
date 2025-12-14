<?php

namespace App;

use App\Exceptions\InvalidAmountException;
use App\Exceptions\InsufficientFundsException;

class BankAccount
{
    private float $balance;

    public function __construct(float $initialBalance)
    {
        if ($initialBalance < 0) {
            throw new InvalidAmountException("Начальный баланс не может быть отрицательным.");
        }
        $this->balance = $initialBalance;
    }

    public function getBalance(): float
    {
        return $this->balance;
    }

    /**
     * @throws InvalidAmountException
     */
    public function deposit(float $amount): void
    {
        if ($amount <= 0) {
            throw new InvalidAmountException("Сумма депозита должна быть положительной.");
        }
        $this->balance += $amount;
    }

    /**
     * @throws InvalidAmountException
     * @throws InsufficientFundsException
     */
    public function withdraw(float $amount): void
    {
        if ($amount <= 0) {
            throw new InvalidAmountException("Сумма снятия должна быть положительной.");
        }
        if ($amount > $this->balance) {
            throw new InsufficientFundsException("Недостаточно средств для снятия.");
        }
        $this->balance -= $amount;
    }
}