<?php

require __DIR__ . '/vendor/autoload.php';
use App\Order;
use App\Customer;
use App\Wallet;
use App\ChargerOrderAction;

$wallet = new Wallet();
$customer = new Customer(new Wallet());
$order = new Order($customer);
$action = new ChargerOrderAction($order);
$action->handle(5.5);
echo "Order processed successfully!";
