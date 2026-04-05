@extends('layouts.app')

@section('content')
<h2>Daftar Paket Internet</h2>
<hr>
{{-- Di sesi 3 flash message di ganti dengan sweet alert2 --}}
{{-- @if (session('sukses'))
<div class="alert alert-success">
    {{ session('sukses') }}
</div>
@endif --}}

<a href="/paket/tambah" class="btn btn-primary mb-3">+ Tambah Paket Baru</a>

<div class="row">
    @foreach ($dataPaket as $paket)
    <div class="col-md-4 mb-3">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">{{ $paket->nama }}</h5>
                <h6 class="card-subtitle mb-2 text-muted">Kecepatan: {{ $paket->kecepatan }}</h6>
                <p class="card-text">Harga: Rp {{ number_format($paket->harga, 0, ',', '.') }} / bulan</p>

                @if ($paket->status == 'promo')
                <span class="badge bg-danger mb-3">Sedang Promo!</span>
                @else
                <span class="badge bg-success mb-3">Tersedia</span>
                @endif

                <br>
                <a href="/paket/{{ $paket->id }}" class="btn btn-outline-primary btn-sm">Lihat Detail</a>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection
