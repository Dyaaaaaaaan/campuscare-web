@extends('layouts.app')

@section('title', $report->title . ' | CampusCare')
@section('meta_description', \Illuminate\Support\Str::limit($report->description ?: ('Detail laporan ' . $report->title . ' di ' . $report->location->building . '.'), 155))
@section('canonical', route('reports.show', $report->seo_slug))

@section('content')
    <article aria-labelledby="report-detail-heading">
        <div class="page-header">
            <h1 id="report-detail-heading">{{ $report->title }}</h1>
            <div class="actions">
                <a href="{{ route('reports.edit', $report->id) }}" class="btn btn-edit">Edit Laporan</a>
                <a href="{{ route('reports.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
            </div>
        </div>

        <section aria-labelledby="report-info-heading" class="card" style="max-width: 100%; margin-bottom: 24px;">
            <h2 id="report-info-heading">Detail Laporan</h2>
            <div class="detail-meta">
                <div class="detail-meta-item">
                    <small>Kategori</small>
                    <strong>{{ $report->category->name }}</strong>
                </div>
                <div class="detail-meta-item">
                    <small>Lokasi</small>
                    <strong>
                        {{ $report->location->building }}{{ $report->location->floor ? ', ' . $report->location->floor : '' }}{{ $report->location->room ? ', ' . $report->location->room : '' }}
                    </strong>
                </div>
                <div class="detail-meta-item">
                    <small>Pelapor</small>
                    <strong>{{ $report->user->name }}</strong>
                </div>
                <div class="detail-meta-item">
                    <small>Tanggal & Status</small>
                    <span>{{ $report->reported_at->format('d-m-Y') }} · <span class="badge {{ $report->status }}">{{ $report->status }}</span></span>
                </div>
            </div>

            <p>{{ $report->description ?: 'Tidak ada deskripsi tambahan.' }}</p>

            @if ($report->image_url)
                <img
                    src="{{ $report->image_url }}"
                    alt="Foto bukti laporan: {{ $report->title }}"
                    width="640"
                    height="400"
                    decoding="async"
                    class="detail-image"
                >
            @endif
        </section>

        <section aria-labelledby="report-history-heading">
            <h2 id="report-history-heading">Riwayat Status</h2>
            <table>
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Status</th>
                        <th>Diubah Oleh</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($report->histories as $history)
                        <tr>
                            <td>{{ $history->created_at?->format('d-m-Y H:i') }}</td>
                            <td><span class="badge {{ $history->status }}">{{ $history->status }}</span></td>
                            <td>{{ $history->user->name ?? '-' }}</td>
                            <td>{{ $history->note ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="empty">Belum ada riwayat status untuk laporan ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </article>
@endsection
