@extends('layouts.app')

@section('title', 'Dashboard Awal')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Dashboard Awal</h1>
            <p class="text-muted mb-0">Kerangka tampilan dasar proyek sebelum implementasi fitur bisnis.</p>
        </div>
        <a href="{{ url('/') }}" class="btn btn-outline-secondary btn-sm">Kembali ke Beranda</a>
    </div>

    <div class="row g-3">
        <div class="col-12 col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="text-muted small">Arsitektur</div>
                    <div class="h5 fw-bold mt-1 mb-2">MVC Standar</div>
                    <p class="text-muted small mb-0">
                        Route &rarr; Controller &rarr; Model &rarr; Blade tanpa lapisan abstraksi tambahan.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="text-muted small">Tampilan</div>
                    <div class="h5 fw-bold mt-1 mb-2">Bootstrap 5</div>
                    <p class="text-muted small mb-0">
                        Layout dipisahkan ke <code>layouts/app.blade.php</code> dan <code>partials/</code>.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="text-muted small">Status Fitur Bisnis</div>
                    <div class="h5 fw-bold mt-1 mb-2">Belum Dibuat</div>
                    <p class="text-muted small mb-0">
                        Menunggu persetujuan fase berikutnya sesuai batasan fase scaffold.
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
