@extends('layouts.app')
@section('content')
    <div id="admin-content">
        <div class="container py-5">
            @include('message.message')
            <div class="row justify-content-center text-center mb-5">
                <div class="col-md-6">
                    <h2 class="admin-heading mb-0">System Configuration</h2>
                    <p class="text-muted mt-2">Manage library-wide parameters for returns and fines.</p>
                </div>
            </div>
            
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card border-0 shadow-lg" style="border-radius: 1.5rem;">
                        <div class="card-body p-5">
                            <form action="{{ route('settings') }}" method="post" autocomplete="off">
                                @csrf
                                <div class="form-group mb-4">
                                    <label class="small text-muted font-weight-bold text-uppercase mb-2 d-flex align-items-center gap-2">
                                        <i data-lucide="calendar-days" style="width: 16px;"></i>
                                        Return Period (Days)
                                    </label>
                                    <input type="number" class="form-control" name="return_days" value="{{ $data->return_days }}"
                                        placeholder="e.g. 10" required style="border-radius: 0.75rem; padding: 0.75rem 1rem;">
                                    @error('return_days')
                                        <div class="text-danger small mt-1">
                                            <i data-lucide="alert-circle" style="width: 12px; margin-right: 4px;"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                
                                <div class="form-group mb-5">
                                    <label class="small text-muted font-weight-bold text-uppercase mb-2 d-flex align-items-center gap-2">
                                        <i data-lucide="banknote" style="width: 16px;"></i>
                                        Overdue Fine Rate
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0 fw-bold" style="border-radius: 0.75rem 0 0 0.75rem;">KES</span>
                                        <input type="number" class="form-control border-start-0" name="fine" value="{{ $data->fine }}" 
                                            placeholder="0.00" required style="border-radius: 0 0.75rem 0.75rem 0; padding: 0.75rem 1rem;">
                                    </div>
                                    @error('fine')
                                        <div class="text-danger small mt-1">
                                            <i data-lucide="alert-circle" style="width: 12px; margin-right: 4px;"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-danger py-3" 
                                            style="background: var(--primary-red); border-radius: 1rem; font-weight: 700; font-size: 1rem; border: none;">
                                        <i data-lucide="refresh-cw" style="width: 18px; margin-right: 8px;"></i>
                                        Save Configuration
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
