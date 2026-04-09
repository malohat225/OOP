<?php

class Payment{
    private $amount;
    public function __construct($amount){
        $this->amount = $amount;
    }
    public function getamount(){
        return $this->amount;
    }
}

class Cash extends Payment{
    public function pay(){
    echo "you paid " . $this->getamount() . " in cash"."<br>";
    }
}
class Card extends Payment{
    public function pay(){
     echo "you paid " . $this->getAmount() . " using card<br>";
    }
}

$cash1 = new Cash(100);
$cash1->pay();

$card1 = new Card(200);
$card1->pay();