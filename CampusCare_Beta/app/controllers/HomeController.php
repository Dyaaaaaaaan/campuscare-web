<?php

declare(strict_types=1);

// MVC - Controller: menyiapkan tampilan frontend CampusCare yang terhubung ke REST API Laravel.
class HomeController
{
    public function index(): void
    {
        $reports = [];

        require __DIR__ . '/../views/home.php';
    }

    public function caraKerja(): void
    {
        require __DIR__ . '/../views/cara-kerja.php';
    }
}
