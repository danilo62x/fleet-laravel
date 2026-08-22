<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        return view('pages.home', ['pageTitle' => null]);
    }

    public function features(): View
    {
        return view('pages.features', ['pageTitle' => 'Recursos']);
    }

    public function fleet(): View
    {
        return view('pages.fleet', ['pageTitle' => 'A frota']);
    }

    public function pricing(): View
    {
        return view('pages.pricing', ['pageTitle' => 'Preços']);
    }

    public function contact(): View
    {
        return view('pages.contact', ['pageTitle' => 'Contato']);
    }
}
