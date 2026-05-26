<?php
class Fruit
{
    public $name;
    public $color;

    function __construct($name, $color) // Constructor di eksekusi saat objek dibuat
    {
        $this->name = $name;
        $this->color = $color;
    }

    function __destruct() // Destructor di eksekusi saat objek sudah tidak digunakan atau saat script selesai
    {
        echo "Name: " . $this->name . ". Color: " . $this->color . ".<br>";
    }
}

$apple = new Fruit('Apple', 'Red');
$banana = new Fruit('Banana', 'Yellow');
