<?php
class Goodbye1
{
    const MESSAGE = "Thank you for visiting W3Schools.com!";
}

echo Goodbye1::MESSAGE; // Access constant

class Goodbye2
{
    const MESSAGE = "Thank you for visiting W3Schools.com!";

    public function bye()
    {
        echo self::MESSAGE; // Access constant
    }
}

$goodbye = new Goodbye2();
$goodbye->bye();
