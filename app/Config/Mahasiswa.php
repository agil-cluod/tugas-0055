<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * GANTI data di bawah ini dengan data diri Anda.
 * Dipakai oleh topbar, sidebar, dan halaman Profil Mahasiswa.
 */
class Mahasiswa extends BaseConfig
{
    public string $nama         = 'Agiel Prasetyo';
    public string $nim          = '25.240.0055';
    public string $kelas        = '3P41';
    public string $prodi        = 'Teknik Informatika';
    public string $fakultas     = 'Fakultas Teknik';
    public string $universitas  = 'Nama Universitas';
    public int    $semester     = 5;
    public string $email        = 'mahasiswa@example.com';
    public string $telepon      = '08xx-xxxx-xxxx';
    public string $alamat       = 'Alamat Anda';
    public string $foto         = 'assets/img/avatar5.png';
    public array  $keahlian     = ['PHP', 'CodeIgniter 4', 'HTML & CSS', 'JavaScript', 'MySQL'];
}
