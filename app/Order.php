<?php

namespace app;

final class Order
{
    public function __construct(private readonly Customer $customer)
    {
    }

    public function debitWalletCustomer(float $amount): void
    {
        $this->customer->debitWalletBalance($amount);
    }
}
