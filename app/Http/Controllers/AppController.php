<?php

namespace App\Http\Controllers;

use App\Support\FlData;
use Illuminate\View\View;

class AppController extends Controller
{
    public function dashboard(): View
    {
        return view('pages.app.dashboard', ['pageTitle' => 'Visão geral']);
    }

    public function vehicles(): View
    {
        return view('pages.app.vehicles', ['pageTitle' => 'Veículos']);
    }

    public function vehicle(string $slug): View
    {
        $vehicle = FlData::vehicleBySlug($slug);

        return view('pages.app.vehicle', [
            'pageTitle' => $vehicle ? FlData::vehicleLabel($vehicle) : 'Veículo não encontrado',
            'slug' => $slug,
        ]);
    }

    public function drivers(): View
    {
        return view('pages.app.drivers', ['pageTitle' => 'Motoristas']);
    }

    public function trips(): View
    {
        return view('pages.app.trips', ['pageTitle' => 'Viagens']);
    }

    public function maintenance(): View
    {
        return view('pages.app.maintenance', ['pageTitle' => 'Manutenção']);
    }

    public function fuel(): View
    {
        return view('pages.app.fuel', ['pageTitle' => 'Abastecimento']);
    }

    public function settings(): View
    {
        return view('pages.app.settings', ['pageTitle' => 'Configurações']);
    }
}
