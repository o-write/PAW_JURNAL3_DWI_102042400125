<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use stdClass;

class MahasiswaController extends Controller
{
    public function index()
    {
        // ==================2==================
        // - Buat object mahasiswa dengan data dummy (nama, nim, email, jurusan, fakultas, foto)
        
        $mahasiswa = new stdClass();
        $mahasiswa->nama = "Dwi Anugrah Febriansyah";
        $mahasiswa->nim = "102042400125";
        $mahasiswa->email = "abangdwi.1357@gmail.com";
        $mahasiswa->jurusan = "Sistem Informasi";
        $mahasiswa->fakultas = "Fakultas Rekayasa Industri";
        $mahasiswa->foto = "images/fotoProfil.jpg"; // URL foto placeholder

        // - Kirim object tersebut ke view 'profil'
        
        return view('profil', ['mahasiswa' => $mahasiswa]);
    }
}