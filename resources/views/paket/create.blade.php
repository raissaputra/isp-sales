@extends('layouts.app')

@section('content')
<h2>Tambah Paket Internet Baru</h2>
<hr>

<div class="card col-md-8">
    <div class="card-body">
        <form action="/paket" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Paket</label>
                <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama') }}">
                @error('nama')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Kecepatan (contoh: 30 Mbps)</label>
                <input type="text" name="kecepatan" class="form-control @error('kecepatan') is-invalid @enderror" value="{{ old('kecepatan') }}">
                @error('kecepatan')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Harga per Bulan (Rp)</label>
                <input type="number" name="harga" class="form-control @error('harga') is-invalid @enderror" value="{{ old('harga') }}">
                @error('harga')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select @error('status') is-invalid @enderror">
                    <option value="aktif" {{ old('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="promo" {{ old('status') == 'promo' ? 'selected' : '' }}>Promo</option>
                </select>
                @error('status')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Simpan Paket</button>
            <a href="/paket" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
