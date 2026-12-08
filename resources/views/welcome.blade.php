@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    @php
        $stacks = [
            ['nama' => 'Laravel MVC Monolith & Blade', 'status' => 'Siap'],
            ['nama' => 'Bootstrap 5, CSS Standar & Vanilla JS', 'status' => 'Siap'],
            ['nama' => 'Eloquent ORM & Konfigurasi MySQL', 'status' => 'Siap'],
            ['nama' => 'Spatie Laravel Permission (Dependency Fase Backend)', 'status' => 'Terpasang'],
            ['nama' => 'PHPUnit, Playwright & Browser MCP', 'status' => 'Siap'],
        ];
    @endphp

    <div class="row g-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <span class="badge text-bg-primary mb-2">CodeBugs Student Edition</span>
                    <h1 class="h3 fw-bold mb-2">Fondasi Proyek Laravel Siap Digunakan</h1>
                    <p class="text-muted mb-3">
                        Halaman awal ini memverifikasi bahwa layout utama Blade (<code>@@extends</code>, <code>@@section</code>,
                        <code>@@yield</code>, dan <code>@@include</code>) serta aset Bootstrap 5 telah berjalan dengan baik
                        tanpa logika bisnis.
                    </p>
                    <a href="{{ url('/dashboard') }}" class="btn btn-primary">
                        Buka Dashboard Awal
                    </a>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-7">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white fw-semibold">Standar Teknologi Terpasang</div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Komponen</th>
                                    <th class="text-end">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($stacks as $stack)
                                    <tr>
                                        <td>{{ $stack['nama'] }}</td>
                                        <td class="text-end">
                                            @if ($stack['status'] === 'Siap')
                                                <span class="badge text-bg-success">{{ $stack['status'] }}</span>
                                            @else
                                                <span class="badge text-bg-info">{{ $stack['status'] }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-5">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white fw-semibold">Langkah Belajar Berikutnya</div>
                <div class="card-body">
                    <ol class="mb-0 ps-3">
                        <li class="mb-2">Lengkapi dokumen kontrak bisnis pada folder <code>docs/</code>.</li>
                        <li class="mb-2">Susun skema database dan migration setelah ERD disetujui.</li>
                        <li class="mb-2">Bangun fitur menggunakan Route, Controller, Model, dan Blade standar.</li>
                        <li>Uji setiap perubahan menggunakan PHPUnit dan Playwright.</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
@endsection
