<?php

class HomeModel
{
    public $table;

    public function __construct()
    {
        $this->table = "home"; // Home no usa tabla, por eso no extiende de Model
    }
}
