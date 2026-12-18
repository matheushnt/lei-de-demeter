# Lei de Demeter

A Lei de Demeter é um princípio de design de software que promove o baixo acoplamento entre os módulos de um sistema.

A ideal central é que um método de um objeto deve falar apenas com seus amigos imediatos, nunca deve atravessar estruturas internas de outros objetos para acessar métodos ou propriedades que estão mais distantes.

Em outras palavras, um objeto deve conhecer apenas os objetos diretamente relacionados a ele e não deve depender de detalhes internos de outros objetos.

A lei foi formulada por Ian Holland em 1987 e é frequentemente resumida pela frase "Não fale com estranhos". Está presente também no Object Calisthenics, sendo a regra 5 "Um ponto por linha".

## Exemplo de violação da Lei de Demeter
```php
<?php
$this->order->getCustomer()->getWallet()->debit($amount);
```

## Exemplo de aplicação da Lei de Demeter
```php
<?php
$this->order->debitWalletCustomer($amount);
```

## Conclusão
A Lei de Demeter é um princípio importante para promover o baixo acoplamento e a coesão entre os módulos de um sistema. Ao seguir essa lei, os desenvolvedores podem criar sistemas mais flexíveis, fáceis de manter e menos propensos a erros.

