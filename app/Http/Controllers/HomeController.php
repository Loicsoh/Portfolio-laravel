<?php

namespace App\Http\Controllers;

use App\Models\About;

class HomeController extends Controller
{
    public function index()
{
    $about = About::latest()->first() ?? new About([
        'name' => 'Votre Nom',
        'home_image' => 'default.jpg'
    ]);
    
    return view('pages.home-page.index-home', ['about' => $about]);
}
}
