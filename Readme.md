## Installation
```bash
composer install
```

## Test
```bash
php index.php
```

## Expected output
```
float(30)
array(2) {
  ["shoes"]=>
  array(11) {
    ["id"]=>
    string(5) "shoes"
    ["key"]=>
    string(5) "shoes"
    ["quantity"]=>
    float(1)
    ["title"]=>
    string(5) "Shoes"
    ["price"]=>
    float(50)
    ["taxRate"]=>
    int(0)
    ["template"]=>
    string(7) "product"
    ["uid"]=>
    string(5) "shoes"
    ["tax"]=>
    float(0)
    ["sum"]=>
    float(50)
    ["sumTax"]=>
    float(0)
  }
  ["promo-code"]=>
  array(13) {
    ["id"]=>
    string(10) "promo-code"
    ["type"]=>
    string(8) "discount"
    ["discount"]=>
    bool(true)
    ["price"]=>
    int(-20)
    ["key"]=>
    string(10) "promo-code"
    ["quantity"]=>
    float(1)
    ["title"]=>
    string(10) "promo-code"
    ["taxRate"]=>
    int(0)
    ["template"]=>
    string(7) "product"
    ["uid"]=>
    string(10) "promo-code"
    ["tax"]=>
    float(-0)
    ["sum"]=>
    float(-20)
    ["sumTax"]=>
    float(-0)
  }
}
```