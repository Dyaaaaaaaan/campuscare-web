@extends('layouts.app')

@section('title', 'Kategori Fasilitas Kampus | CampusCare')
@section('meta_description', 'Daftar kategori kerusakan dan pemeliharaan fasilitas kampus yang dapat dilaporkan melalui CampusCare.')
@section('canonical', route('categories.index'))

@section('content')
    <section aria-labelledby="categories-heading">
        <h1 id="categories-heading">Daftar Kategori</h1>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Deskripsi</th>
                    <th>Jumlah Laporan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $category->name }}</td>
                        <td>{{ $category->description ?? '-' }}</td>
                        <td>{{ $category->reports_count }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="empty">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection

