<?php

namespace app;

final class Customer
{
    public function __construct(private readonly Wallet $wallet)
    {
    }

    public function getWallet(): Wallet
    {
        return $this->wallet;
    }
}
