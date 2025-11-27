<?php

use Kirby\Cms\App;

require 'kirby/bootstrap.php';

$kirby = new App();

$shoesPage = page('shoes'); // price is 50
$promoCodePage = page('promo-code');
$price = -20;

$cart = cart();

$cart = $cart->add([
  'id'       => $shoesPage->id(),
]);

$cart->add([
  'id'       => $promoCodePage->id(),
  'type'     => 'discount',
  'discount' => true,
  'price'    => $price,
]);

var_dump($cart->getSum(), $cart->toArray());
