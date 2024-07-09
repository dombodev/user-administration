<?php

namespace Classes;

class Validator
{
    public static function validateEmail($email)
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }

    public static function trim($data)
    {
        $data = trim($data);
        $data = htmlspecialchars($data, ENT_QUOTES);
        return $data;
    }
}
