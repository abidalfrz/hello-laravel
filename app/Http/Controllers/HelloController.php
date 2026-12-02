<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class HelloController extends Controller
{
    public function index(): View
    {
        $data = [
            'Title' => 'Hello World',
            'Message' => 'Hello World!',
            'Name' => 'Muhammad Abid Baihaqi Al Faridzi',
            'NRP' => '5025241133',
        ];

        return view('hello', $data);
    }

    public function greet(string $name): View
    {
        return view('greeting', ['name' => $name]);
    }
}
