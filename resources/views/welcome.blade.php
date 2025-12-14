@extends('layouts.main')

@section('title', 'SmartFlood - Selamat Datang')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-10 text-center">

            <div class="card p-5">
                <h1 class="fw-bold mb-3">
                    🌧 SmartFlood Kabupaten Bandung
                </h1>

                <p class="text-muted mb-4 fs-5">
                    Sistem monitoring dan pelaporan banjir berbasis web
                    untuk mendukung Smart City Kabupaten Bandung secara
                    real-time dan terintegrasi.
                </p>

                @guest
                    <div class="d-flex justify-content-center gap-3">
                        <a href="{{ route('login') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-outline-primary btn-lg">
                            <i class="fas fa-user-plus"></i> Register
                        </a>
                    </div>
                @else
                    <a href="{{ route('dashboard') }}" class="btn btn-success btn-lg">
                        <i class="fas fa-home"></i> Masuk Dashboard
                    </a>
                @endguest

            </div>

        </div>
    </div>
@endsection
