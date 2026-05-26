<?php
class greeting
{
    // static method
    public static function welcome()
    {
        echo "Hello World!";
    }

    // non-static method
    public function __construct()
    {
        self::welcome();
    }
}

new greeting();

class A
{
    public static function welcome()
    {
        echo "Hello World!";
    }
}

class B
{
    public function message1()
    {
        A::welcome();
    }
}

$obj = new B();
echo $obj->message();
