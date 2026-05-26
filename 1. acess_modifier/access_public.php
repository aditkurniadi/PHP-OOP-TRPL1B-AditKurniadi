<?php
class Fruit2
{
    public $name;

    public function get_details()
    {
        echo "Name: " . $this->name . ".";
    }
}

$apple = new Fruit2();
$apple->name = "Apple"; // Can be accessed directly
$apple->get_details();
