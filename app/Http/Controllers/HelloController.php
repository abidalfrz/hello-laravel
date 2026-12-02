<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class HelloController extends Controller
{
    public function index(): View
    {
        $data = [
            'Title' => 'Hello World',
            'Message' => 'Hello World!'
        ];

        return view('hello', $data);
    }

    public function greet(): View
    {
        return view('greeting');
    }
}
