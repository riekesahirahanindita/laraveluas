<?php

namespace App\Http\Controllers;

use App\Models\Booth;
use App\Models\Exhibition;
use Illuminate\Http\Request;
use App\Models\Exhibitor;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'activeExhibitions' => Exhibition::where('status', 'published')->count(),
            'totalBooths' => Booth::count(),
            'totalExhibitors' => Exhibitor::count(),
        ]);
    }

    public function stats(): array
    {
        return [
            'activeExhibitions' => Exhibition::where('status', 'published')->count(),
            'totalBooths' => Booth::count(),
            'totalExhibitors' => Exhibitor::count(),
        ];
    }
}
