<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Location;
use App\Models\Report;
use App\Models\ReportHistory;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ReportController extends Controller
{
    // READ
    public function index(): View
    {
        $reports = Report::with(['user', 'category', 'location'])
            ->latest('id')
            ->get();

        return view('reports.index', compact('reports'));
    }

    // DETAIL (SEO-friendly slug URL)
    public function show(string $slug): View|RedirectResponse
    {
        if (!preg_match('/-(\d+)$/', $slug, $matches) && !ctype_digit($slug)) {
            abort(404);
        }

        $id = (int) ($matches[1] ?? $slug);
        $report = Report::with(['user', 'category', 'location', 'histories.user'])->findOrFail($id);

        if ($slug !== $report->seo_slug) {
            return redirect()->route('reports.show', $report->seo_slug, 301);
        }

        return view('reports.show', compact('report'));
    }

    // FORM CREATE
    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        $locations = Location::orderBy('building')->get();
        $users = User::orderBy('name')->get();

        return view('reports.create', compact('categories', 'locations', 'users'));
    }

    // CREATE
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'category_id' => 'required|exists:categories,id',
            'location_id' => 'required|exists:locations,id',
            'title' => 'required|string|max:100',
            'description' => 'nullable|string',
            'status' => 'nullable|in:Menunggu,Diajukan,Diverifikasi,Diproses,Selesai',
            'reported_at' => 'nullable|date',
            'image' => 'required|image|max:2048',
        ], [
            'title.required' => 'Judul laporan wajib diisi.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'location_id.required' => 'Lokasi wajib dipilih.',
            'user_id.required' => 'Pelapor wajib dipilih.',
            'image.required' => 'File gambar bukti laporan wajib dipilih.',
            'image.image' => 'File yang diunggah harus berupa gambar (JPG, JPEG, PNG, GIF, BMP, atau WEBP).',
            'image.max' => 'Ukuran file gambar maksimal 2048 KB (2 MB).',
        ]);

        $file = $request->file('image');
        $path = $file->store('reports', 'public');

        $report = Report::create([
            'user_id' => $validated['user_id'],
            'category_id' => $validated['category_id'],
            'location_id' => $validated['location_id'],
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'image' => $path,
            'status' => $validated['status'] ?? 'Menunggu',
            'reported_at' => $validated['reported_at'] ?? now()->toDateString(),
        ]);

        ReportHistory::create([
            'report_id' => $report->id,
            'user_id' => $report->user_id,
            'status' => $report->status,
            'note' => 'Laporan dibuat melalui form CRUD Laravel',
        ]);

        return redirect()->route('reports.index')->with('success', 'Laporan berhasil ditambahkan.');
    }

    // FORM EDIT
    public function edit($id): View
    {
        $report = Report::findOrFail($id);
        $categories = Category::orderBy('name')->get();
        $locations = Location::orderBy('building')->get();
        $users = User::orderBy('name')->get();

        return view('reports.edit', compact('report', 'categories', 'locations', 'users'));
    }

    // UPDATE
    public function update(Request $request, $id): RedirectResponse
    {
        $report = Report::findOrFail($id);

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'category_id' => 'required|exists:categories,id',
            'location_id' => 'required|exists:locations,id',
            'title' => 'required|string|max:100',
            'description' => 'nullable|string',
            'status' => 'nullable|in:Menunggu,Diajukan,Diverifikasi,Diproses,Selesai',
            'reported_at' => 'nullable|date',
            'image' => 'nullable|image|max:2048',
        ], [
            'title.required' => 'Judul laporan wajib diisi.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'location_id.required' => 'Lokasi wajib dipilih.',
            'user_id.required' => 'Pelapor wajib dipilih.',
            'image.image' => 'File yang diunggah harus berupa gambar (JPG, JPEG, PNG, GIF, BMP, atau WEBP).',
            'image.max' => 'Ukuran file gambar maksimal 2048 KB (2 MB).',
        ]);

        $oldStatus = $report->status;

        $data = [
            'user_id' => $validated['user_id'],
            'category_id' => $validated['category_id'],
            'location_id' => $validated['location_id'],
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'] ?? $report->status,
            'reported_at' => $validated['reported_at'] ?? $report->reported_at,
        ];

        if ($request->hasFile('image')) {
            $this->deleteStoredImage($report->image);
            $data['image'] = $request->file('image')->store('reports', 'public');
        }

        $report->update($data);

        if ($oldStatus !== $report->status) {
            ReportHistory::create([
                'report_id' => $report->id,
                'user_id' => $report->user_id,
                'status' => $report->status,
                'note' => 'Status diubah melalui form Edit Laravel',
            ]);
        }

        return redirect()->route('reports.index')->with('success', 'Laporan berhasil diperbarui.');
    }

    // DELETE
    public function destroy($id): RedirectResponse
    {
        $report = Report::findOrFail($id);
        $this->deleteStoredImage($report->image);
        $report->delete();

        return redirect()->route('reports.index')->with('success', 'Laporan berhasil dihapus.');
    }

    private function deleteStoredImage(?string $image): void
    {
        if (
            $image &&
            !str_starts_with($image, 'http://') &&
            !str_starts_with($image, 'https://') &&
            !str_starts_with($image, 'data:')
        ) {
            Storage::disk('public')->delete($image);
        }
    }
}
