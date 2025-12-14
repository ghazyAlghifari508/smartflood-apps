@extends('layouts.main')

@section('title', 'Login - SmartFlood')

@section('content')
<div class="row">
    <div class="col-md-5 offset-md-3.5 mt-5">
        <div class="card border-0 shadow">
            <div class="card-body p-5">
                <h3 class="text-center mb-4">
                    <i class="fas fa-sign-in-alt"></i> Login SmartFlood
                </h3>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" 
                               name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                        @error('email')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" 
                               name="password" required autocomplete="current-password">
                        @error('password')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3 form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label" for="remember">
                            Ingat saya
                        </label>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 mb-3">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </button>

                    <p class="text-center text-muted">
                        Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
                    </p>
                </form>

                <hr>

                <div class="alert alert-info">
                    <h6>Akun Contoh:</h6>
                    <p class="mb-2"><strong>Admin:</strong><br>Email: admin@smartflood.com<br>Password: password</p>
                    <p class="mb-0"><strong>User:</strong><br>Email: user@smartflood.com<br>Password: password</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
