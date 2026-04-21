<?php

namespace App\Http\Controllers;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact'); // menampilkan file resources/views/home.blade.php
    }
}
