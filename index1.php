<?php

class Person
{
    public $name;
    public $age;

    public function __construct($name,$age){
      $this->name = $name;
      $this->age = $age;

    }
}

class Student extends Person{
    public $grade;
    public function __construct($name,$age,$grade){
       $this->name = $name;
       $this->age = $age; 
       $this->grade = $grade;
    }
    public function grade(){
    echo "student's name is $this->name and her/his age $this->age his/her grade $this->grade";
}
}

class Teacher extends Person{
    public $subject_name;
     public function __construct($name,$age,$subject_name){
       $this->name = $name;
       $this->age = $age; 
       $this->subject_name = $subject_name;
    }
    public function subject_name(){
    echo "teacher's name is $this->name and her/his age is $this->age and her subject is $this->subject_name ";
    }
}

$student1 = new Student("malohat",16,5);
$teacher1 = new Teacher("muhlisa",25,"math");

$student1->grade();
$teacher1->subject_name();
