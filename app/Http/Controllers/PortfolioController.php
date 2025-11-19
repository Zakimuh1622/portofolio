<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index()
    {
        $data = [
            'name' => 'Muh Zaki',
            'title' => 'Web Developer',
        ];

        return view('portfolio.index', $data);
    }

    public function about()
    {
        $data = [
            'about' => 'Saya adalah seorang developer pemula yang sedang belajar Laravel dan membuat portofolio.',
        ];

        return view('portfolio.about', $data);
    }

    public function contact()
    {
        $data = [
            'email' => 'zaki@example.com',
            'phone' => '081234567890'
        ];

        return view('portfolio.contact', $data);
    }

    public function project()
    {
        $projects = [
            ['name' => 'Website Portofolio', 'year' => 2024],
            ['name' => 'Aplikasi Kasir', 'year' => 2023],
            ['name' => 'Sistem Pemesanan Makanan', 'year' => 2024],
        ];

        return view('portfolio.project', compact('projects'));
    }
}

