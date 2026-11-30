<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index(): string
    {
        // Data contoh. Nantinya bisa diganti dengan data dari Model/database.
        $data = [
            'title'     => 'Dashboard',
            'statistik' => [
                ['label' => 'Mata Kuliah', 'nilai' => 8,      'ikon' => 'fa-book',           'warna' => 'info'],
                ['label' => 'Total SKS',   'nilai' => 21,     'ikon' => 'fa-layer-group',    'warna' => 'success'],
                ['label' => 'Semester',    'nilai' => 5,      'ikon' => 'fa-calendar-alt',   'warna' => 'warning'],
                ['label' => 'IPK',         'nilai' => '3.50', 'ikon' => 'fa-graduation-cap', 'warna' => 'danger'],
            ],
            'jadwal' => [
                ['hari' => 'Senin',  'matkul' => 'Pemrograman Web', 'jam' => '08.00 - 10.30'],
                ['hari' => 'Rabu',   'matkul' => 'Basis Data',      'jam' => '10.30 - 13.00'],
                ['hari' => 'Jumat',  'matkul' => 'Rekayasa Perangkat Lunak', 'jam' => '13.30 - 16.00'],
            ],
        ];

        return view('dashboard/index', $data);
    }
}
