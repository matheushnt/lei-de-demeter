<?php

namespace app;

use RuntimeException;

final class Wallet
{
    private float $balance = 10.0;

    public function setBalance(float $amount): void
    {
        if ($amount > $this->balance) {
            throw new RuntimeException('Insufficient balance');
        }
        $this->balance -= $amount;
    }
}
