@extends('layouts.app')

@section('title', 'Tambah Laporan Baru | CampusCare')
@section('meta_description', 'Formulir penambahan laporan kerusakan fasilitas kampus baru pada sistem CampusCare.')
@section('meta_robots', 'noindex, follow')

@section('content')
    <section aria-labelledby="create-report-heading">
        <h1 id="create-report-heading">Tambah Laporan Baru</h1>

    <div class="card">
        <form action="{{ route('reports.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label for="title">Judul Laporan</label>
                <input type="text" id="title" name="title" value="{{ old('title') }}" placeholder="Contoh: AC Rusak di Ruang 301" required>
                @error('title')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="category_id">Kategori</label>
                <select id="category_id" name="category_id" required>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="location_id">Lokasi</label>
                <select id="location_id" name="location_id" required>
                    @foreach ($locations as $location)
                        <option value="{{ $location->id }}" {{ old('location_id') == $location->id ? 'selected' : '' }}>
                            {{ $location->building }}{{ $location->floor ? ', ' . $location->floor : '' }}{{ $location->room ? ', ' . $location->room : '' }}
                        </option>
                    @endforeach
                </select>
                @error('location_id')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="user_id">Pelapor</label>
                <select id="user_id" name="user_id" required>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }} ({{ $user->role }})</option>
                    @endforeach
                </select>
                @error('user_id')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="reported_at">Tanggal Laporan</label>
                <input type="date" id="reported_at" name="reported_at" value="{{ old('reported_at', date('Y-m-d')) }}" required>
                @error('reported_at')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status">
                    @foreach (['Menunggu', 'Diajukan', 'Diverifikasi', 'Diproses', 'Selesai'] as $status)
                        <option value="{{ $status }}" {{ old('status', 'Menunggu') === $status ? 'selected' : '' }}>{{ $status }}</option>
                    @endforeach
                </select>
                @error('status')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="description">Deskripsi Masalah</label>
                <textarea id="description" name="description" rows="4" placeholder="Jelaskan detail kerusakan...">{{ old('description') }}</textarea>
                @error('description')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="image">Foto Bukti Laporan</label>
                <input type="file" id="image" name="image" accept="image/*" required>
                <small class="file-hint">Wajib berupa gambar (JPG, PNG, GIF, WEBP), maksimal 2048 KB (2 MB).</small>
                @error('image')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Simpan Laporan</button>
                <a href="{{ route('reports.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
    </section>
@endsection
