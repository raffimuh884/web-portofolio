<?php

namespace App\Http\Controllers;

class SkillsController extends Controller
{
    public function index()
    {
        return view('skills'); // menampilkan file resources/views/home.blade.php
    }
}
