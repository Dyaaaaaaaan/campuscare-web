@extends('layouts.app')

@section('title', 'Lokasi Gedung & Ruangan Kampus | CampusCare')
@section('meta_description', 'Daftar lokasi gedung, lantai, dan ruangan fasilitas kampus yang tercatat dalam sistem CampusCare.')
@section('canonical', route('locations.index'))

@section('content')
    <section aria-labelledby="locations-heading">
        <h1 id="locations-heading">Daftar Lokasi</h1>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Gedung</th>
                    <th>Lantai</th>
                    <th>Ruangan</th>
                    <th>Jumlah Laporan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($locations as $location)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $location->building }}</td>
                        <td>{{ $location->floor ?? '-' }}</td>
                        <td>{{ $location->room ?? '-' }}</td>
                        <td>{{ $location->reports_count }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty">Belum ada lokasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection

