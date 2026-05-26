<?php
class Fruit4
{
    private $name;

    public function get_details()
    {
        echo "Name: " . $this->name . ".";
    }
}

$apple = new Fruit4();
$apple->name = "Apple"; // Error: Cannot access private property
$apple->get_details();
