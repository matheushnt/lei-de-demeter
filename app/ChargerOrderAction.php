<?php

namespace app;

class ChargerOrderAction
{
    public function __construct(private readonly Order $order)
    {
    }

    public function handle(float $amount): void
    {
        $this->order->debitWalletCustomer($amount);
    }
}
