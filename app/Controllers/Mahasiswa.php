<?php

namespace App\Controllers;

class Mahasiswa extends BaseController
{
    public function profil(): string
    {
        $data = [
            'title'     => 'Profil Mahasiswa',
            'mahasiswa' => config('Mahasiswa'),
        ];

        return view('mahasiswa/profil', $data);
    }
}
