<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

class MainController extends Controller
{
    public function __invoke(): \Inertia\Response
    {
        return Inertia::render('Main', []);
    }
}
