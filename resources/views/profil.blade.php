@extends('layouts.app')

@section('title', 'Profil Mahasiswa')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-10"> 
            <div class="card shadow-sm">
                
                <div class="card-header bg-white border-bottom">
                    <h5 class="card-title mb-0 py-2">Data Profil Mahasiswa</h5>
                </div>

                <div class="card-body p-4">
                    
                    <div class="mb-4 text-start"> 
                        <img src="{{ $mahasiswa->foto }}" 
                             alt="Foto Profil" 
                             class="rounded-circle img-thumbnail" 
                             style="width: 120px; height: 120px; object-fit: cover;">
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tbody>
                                <tr>
                                    <th class="bg-light fw-bold" width="25%">Nama</th>
                                    <td>{{ $mahasiswa->nama }}</td>
                                </tr>
                                <tr>
                                    <th class="bg-light fw-bold">NIM</th>
                                    <td>{{ $mahasiswa->nim }}</td>
                                </tr>
                                <tr>
                                    <th class="bg-light fw-bold">Email</th>
                                    <td>{{ $mahasiswa->email }}</td>
                                </tr>
                                <tr>
                                    <th class="bg-light fw-bold">Jurusan</th>
                                    <td>{{ $mahasiswa->jurusan }}</td>
                                </tr>
                                <tr>
                                    <th class="bg-light fw-bold">Fakultas</th>
                                    <td>{{ $mahasiswa->fakultas }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        <a href="{{ route('dashboard') }}" class="btn btn-primary">Kembali ke Dashboard</a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection