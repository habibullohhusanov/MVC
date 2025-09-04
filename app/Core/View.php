<?php

namespace App\Core;

class View {
    public static function view(string $path)
    {
        return __DIR__ . './../Views/' . $path . '.php';
    }
}