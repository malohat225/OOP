<?php

class Product{
      public $name;
    public $price;

    public function __construct($name,$price){
      $this->name = $name;
      $this->price = $price;

    }

    public function info()
    {
        return "product: $this->name" . "<br>" .  "price: $this->price";
    }
}
class Electronics extends Product{
    public $warranty;
    public function __construct($name,$price,$warranty){
      $this->name = $name;
      $this->price = $price;
      $this->warranty = $warranty;
    }
    public function calc_discount(){
        return $this->price * 1.3;
    }
}

class Clothes extends Product{
    public $size;

    public function __construct($name,$price,$size){
      $this->name = $name;
      $this->price = $price;
      $this->size = $size;

    }
    public function calc_discount(){
        return $this->price * 1.1;
    }
}

$electronics1 = new Electronics("oven",500,"2 years");

echo $electronics1->info() . "<br>";           
echo "discount: " . $electronics1->calc_discount() . "<br>";

$clothes1 = new Electronics("T-shirt",200,"XXL");

echo $clothes1->info() . "<br>";           
echo "discount: " . $clothes1->calc_discount();


