<?php
class greeting
{
    // static method
    public static function welcome()
    {
        echo "Hello World!";
    }
}

// Call static method directly
greeting::welcome();

class calc
{
    // static method
    public static function sum($x, $y)
    {
        return $x * $y;
    }
}

// Call static method
$res = calc::sum(6, 4);
echo $res;
