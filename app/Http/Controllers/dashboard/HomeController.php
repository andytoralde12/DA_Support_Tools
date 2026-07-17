<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $stats = [
            [
                'title' => 'IMPORTABLES LOOKUP',
                'description' => 'Module',
                'icon' => 'users',
                'link' => route('dashboard.importables')
            ],
        ];

        if (auth()->user()->can('sps_rfi')) {
            $stats[] = [
                'title' => 'SPS AND RFI UPDATES',
                'description' => 'Module',
                'icon' => 'ship',
                'link' => route('sps.rfi.index')
            ];
        }

        $stats[] = [
            'title' => 'Avg. Click Rate',
            'description' => '24.57%',
            'icon' => 'cursor',
            'link' => route('dashboard.home')
        ];

        return view('dashboard.home', compact('stats'));
    }
}
