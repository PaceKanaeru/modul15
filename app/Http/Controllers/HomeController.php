<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Position;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    function index()
    {
        $pageTitle = 'Home';

        // Grafik batang: jumlah karyawan per posisi
        $positions = Position::withCount('employees')->get();

        // Grafik doughnut: jumlah karyawan per kelompok umur
        $ageGroups = [
            '20-29 tahun' => Employee::whereBetween('age', [20, 29])->count(),
            '30-39 tahun' => Employee::whereBetween('age', [30, 39])->count(),
            '40-50 tahun' => Employee::whereBetween('age', [40, 50])->count(),
        ];

        return view('home', [
            'pageTitle' => $pageTitle,
            'labels' => $positions->pluck('name'),
            'counts' => $positions->pluck('employees_count'),
            'ageLabels' => array_keys($ageGroups),
            'ageCounts' => array_values($ageGroups),
        ]);
    }
}