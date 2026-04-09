@extends('layouts.guest')
@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="text-center mb-4">
                    <div class="logo-container mb-4">
                        <img src="{{ asset('images/logo.jpeg') }}" alt="LibraCore Logo" style="height: 100px; width: auto; object-fit: contain;">
                    </div>
                    <h2 class="mt-2" style="font-family: 'Outfit', sans-serif; font-weight: 800; color: #111;">LibManage</h2>
                    <p class="text-muted">Welcome back, please login</p>
                </div>
                
                <div class="card border-0 shadow-lg" style="border-radius: 1.5rem; overflow: hidden;">
                    <div class="card-body p-4 p-md-5">
                        <form action="{{ route('login') }}" method="post">
                            @csrf
                            <h3 class="h5 mb-4 font-weight-bold">Admin Login</h3>
                            
                            <div class="form-group mb-3">
                                <label class="small text-muted font-weight-bold text-uppercase mb-1">Username</label>
                                <input type="text" name="username" class="form-control form-control-lg" value="{{ old('username') }}"
                                    placeholder="Enter username" style="font-size: 0.9rem;" required>
                            </div>
                            
                            <div class="form-group mb-4">
                                <label class="small text-muted font-weight-bold text-uppercase mb-1">Password</label>
                                <input type="password" name="password" class="form-control form-control-lg" value="" 
                                    placeholder="••••••••" style="font-size: 0.9rem;" autocomplete="off" required>
                            </div>
                            
                            <button type="submit" name="login" class="btn btn-danger btn-lg w-100 justify-content-center py-3" style="border-radius: 1rem; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase; background: var(--primary-red); border: none;">
                                <span>Login</span>
                                <i data-lucide="arrow-right" class="ms-2" style="width: 18px;"></i>
                            </button>
                        </form>
                    </div>
                </div>

                @if($errors->has('login'))
                    <div class='alert alert-danger mt-3 border-0' style="border-radius: 0.75rem;">
                        <div class="d-flex align-items-center gap-2">
                            <i data-lucide="alert-circle" style="width: 18px;"></i>
                            <span>{{ $errors->first('login') }}</span>
                        </div>
                    </div>
                @endif
                
                <p class="text-center mt-4 text-muted small">
                    &copy; {{ date('Y') }} Library Management System
                </p>
            </div>
        </div>
    </div>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons();
    </script>
@endsection

