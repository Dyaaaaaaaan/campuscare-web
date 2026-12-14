@extends('layouts.app')

@section('title', 'Edit Laporan #' . $report->id . ' | CampusCare')
@section('meta_description', 'Perbarui informasi, status, dan bukti foto laporan fasilitas kampus #' . $report->id . ' di CampusCare.')
@section('meta_robots', 'noindex, follow')

@section('content')
    <section aria-labelledby="edit-report-heading">
        <h1 id="edit-report-heading">Edit Laporan #{{ $report->id }}</h1>

    <div class="card">
        <form action="{{ route('reports.update', $report->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="title">Judul Laporan</label>
                <input type="text" id="title" name="title" value="{{ old('title', $report->title) }}" required>
                @error('title')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="category_id">Kategori</label>
                <select id="category_id" name="category_id" required>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $report->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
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
                        <option value="{{ $location->id }}" {{ old('location_id', $report->location_id) == $location->id ? 'selected' : '' }}>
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
                        <option value="{{ $user->id }}" {{ old('user_id', $report->user_id) == $user->id ? 'selected' : '' }}>
                            {{ $user->name }} ({{ $user->role }})
                        </option>
                    @endforeach
                </select>
                @error('user_id')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="reported_at">Tanggal Laporan</label>
                <input type="date" id="reported_at" name="reported_at" value="{{ old('reported_at', $report->reported_at->format('Y-m-d')) }}" required>
                @error('reported_at')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status">
                    @foreach (['Menunggu', 'Diajukan', 'Diverifikasi', 'Diproses', 'Selesai'] as $status)
                        <option value="{{ $status }}" {{ old('status', $report->status) === $status ? 'selected' : '' }}>
                            {{ $status }}
                        </option>
                    @endforeach
                </select>
                @error('status')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="description">Deskripsi Masalah</label>
                <textarea id="description" name="description" rows="4">{{ old('description', $report->description) }}</textarea>
                @error('description')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="image">Foto Bukti Laporan</label>
                @if ($report->image)
                    @php
                        $currentImageUrl = str_starts_with($report->image, 'http') || str_starts_with($report->image, 'data:')
                            ? $report->image
                            : asset('storage/' . $report->image);
                    @endphp
                    <img src="{{ $currentImageUrl }}" alt="Foto bukti saat ini untuk laporan {{ $report->title }}" width="220" height="160" loading="lazy" decoding="async" class="preview-img">
                @endif
                <input type="file" id="image" name="image" accept="image/*">
                <small class="file-hint">Opsional: pilih gambar baru untuk mengganti foto, maks. 2048 KB.</small>
                @error('image')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Perbarui Laporan</button>
                <a href="{{ route('reports.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
    </section>
@endsection
