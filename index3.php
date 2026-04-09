<?php

class Payment{
    public $name;
    public $salary;

     public function __construct($name,$salary){
      $this->name = $name;
      $this->salary = $salary;

    }

    public function info(){
        return "name: $this->name" . "<br>". "salary: $this->salary";
    }
}

class Manager extends Payment{
    public function calc_bonus(){
        return $this->salary * 1.2;
    }
}

class Worker extends Payment{
    public function calc_bonus(){
    return $this->salary * 1.1;
    }
}

// $manager1 = new Manager("malohat", 5000);
// echo $manager1->info() . "<br>";          
// echo "Bonus: " . $manager1->calc_bonus() . "<br>";

$worker1 = new Worker("mubina", 3000);
echo $worker1->info() . "<br>";           
echo "Bonus: " . $worker1->calc_bonus();