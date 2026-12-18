<?php

namespace app;

final class Customer
{
    public function __construct(private readonly Wallet $wallet)
    {
    }

    public function debitWalletBalance(float $amount): void
    {
        $this->wallet->setBalance($amount);
    }
}
