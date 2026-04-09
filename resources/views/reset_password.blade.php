@extends('layouts.app')
@section('content')
    <div id="admin-content">
        <div class="container">
            <div class="row">
                <div class="col-md-3">
                    <h2 class="admin-heading">Account Settings</h2>
                </div>
            </div>
            <div class="row justify-content-center mt-4">
                <div class="col-md-6">
                    <div class="card border-0 shadow-lg" style="border-radius: 1.5rem;">
                        <div class="card-body p-5">
                            <form action="{{ route('change_password') }}" method="post" autocomplete="off">
                                @csrf
                                
                                <!-- Name Field -->
                                <div class="form-group mb-4">
                                    <label class="small text-muted font-weight-bold text-uppercase mb-2 d-flex align-items-center gap-2">
                                        <i data-lucide="user" style="width: 16px;"></i>
                                        Full Name
                                    </label>
                                    <input type="text" class="form-control" name="name" value="{{ old('name', auth()->user()->name) }}" placeholder="Enter your name" required style="border-radius: 0.75rem; padding: 0.75rem 1rem;">
                                    @error('name')
                                        <div class="text-danger small mt-1">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <hr class="my-4" style="opacity: 0.1;">

                                <div class="form-group mb-4">
                                    <label class="small text-muted font-weight-bold text-uppercase mb-2 d-flex align-items-center gap-2">
                                        <i data-lucide="key" style="width: 16px;"></i>
                                        Current Password <span class="text-danger">*</span>
                                    </label>
                                    <input type="password" class="form-control" name="c_password" placeholder="••••••••" required autocomplete="new-password" style="border-radius: 0.75rem; padding: 0.75rem 1rem;">
                                    <small class="text-muted mt-1 d-block">Required to verify your identity</small>
                                    @error('c_password')
                                        <div class="text-danger small mt-1">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="form-group mb-4">
                                    <label class="small text-muted font-weight-bold text-uppercase mb-2 d-flex align-items-center gap-2">
                                        <i data-lucide="lock" style="width: 16px;"></i>
                                        New Password (Optional)
                                    </label>
                                    <input type="password" class="form-control" name="password" placeholder="••••••••" autocomplete="new-password" style="border-radius: 0.75rem; padding: 0.75rem 1rem;">
                                    @error('password')
                                        <div class="text-danger small mt-1">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="form-group mb-5">
                                    <label class="small text-muted font-weight-bold text-uppercase mb-2 d-flex align-items-center gap-2">
                                        <i data-lucide="shield-check" style="width: 16px;"></i>
                                        Confirm New Password
                                    </label>
                                    <input type="password" class="form-control" name="password_confirmation" placeholder="••••••••" autocomplete="new-password" style="border-radius: 0.75rem; padding: 0.75rem 1rem;">
                                </div>

                                <div class="d-grid">
                                    <button type="submit" class="btn btn-danger py-3" style="background: var(--primary-red); border-radius: 1rem; font-weight: 700; border: none; text-transform: uppercase; letter-spacing: 0.05em;">
                                        Save Changes
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
