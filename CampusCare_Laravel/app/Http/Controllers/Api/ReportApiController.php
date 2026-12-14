<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Location;
use App\Models\Report;
use App\Models\ReportHistory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReportApiController extends Controller
{
    public function index(): JsonResponse
    {
        $reports = Report::with(['user:id,name,email,role', 'category:id,name', 'location:id,building,floor,room'])
            ->latest('id')
            ->get();

        return response()->json([
            'data' => $reports,
            'message' => 'success',
        ], 200);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:100',
            'description' => 'required|string',
            'category_id' => 'required_without:category|nullable|exists:categories,id',
            'category' => 'required_without:category_id|nullable|string|max:100',
            'location_id' => 'required_without:location|nullable|exists:locations,id',
            'location' => 'required_without:location_id|nullable|string|max:255',
            'status' => 'sometimes|in:Menunggu,Diajukan,Diverifikasi,Diproses,Selesai',
            'reported_at' => 'sometimes|date',
            'image' => 'nullable|image|max:2048',
            'gambar' => 'nullable|image|max:2048',
        ], [
            'title.required' => 'Judul laporan wajib diisi.',
            'description.required' => 'Deskripsi laporan wajib diisi.',
            'category_id.required_without' => 'Kategori wajib dipilih.',
            'category.required_without' => 'Kategori wajib diisi.',
            'location_id.required_without' => 'Lokasi wajib dipilih.',
            'location.required_without' => 'Lokasi wajib diisi.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.max' => 'Ukuran file gambar maksimal 2048 KB (2 MB).',
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
            'gambar.max' => 'Ukuran file gambar maksimal 2048 KB (2 MB).',
        ]);

        $categoryId = $this->resolveCategoryId($request, true);
        $locationId = $this->resolveLocationId($request, true);
        $userId = $request->user()->id;

        $imagePath = null;
        $uploadedFile = $request->file('image') ?? $request->file('gambar');
        if ($uploadedFile) {
            $imagePath = $uploadedFile->store('reports', 'public');
        }

        $report = Report::create([
            'user_id' => $userId,
            'category_id' => $categoryId,
            'location_id' => $locationId,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'image' => $imagePath,
            'status' => $validated['status'] ?? 'Menunggu',
            'reported_at' => $validated['reported_at'] ?? now()->toDateString(),
        ]);

        ReportHistory::create([
            'report_id' => $report->id,
            'user_id' => $userId,
            'status' => $report->status,
            'note' => 'Laporan dibuat melalui REST API',
        ]);

        return response()->json([
            'message' => 'Berhasil',
            'data' => $report->load(['user:id,name,email,role', 'category:id,name', 'location:id,building,floor,room']),
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $report = Report::with(['user:id,name,email,role', 'category:id,name', 'location:id,building,floor,room'])
            ->find($id);

        if (!$report) {
            return response()->json([
                'message' => 'Laporan tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'data' => $report,
        ], 200);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $report = Report::find($id);

        if (!$report) {
            return response()->json([
                'message' => 'Laporan tidak ditemukan.',
            ], 404);
        }

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:100',
            'description' => 'sometimes|required|string',
            'category_id' => 'sometimes|nullable|exists:categories,id',
            'category' => 'sometimes|nullable|string|max:100',
            'location_id' => 'sometimes|nullable|exists:locations,id',
            'location' => 'sometimes|nullable|string|max:255',
            'status' => 'sometimes|in:Menunggu,Diajukan,Diverifikasi,Diproses,Selesai',
            'reported_at' => 'sometimes|date',
            'image' => 'nullable|image|max:2048',
            'gambar' => 'nullable|image|max:2048',
        ], [
            'title.required' => 'Judul laporan wajib diisi.',
            'description.required' => 'Deskripsi laporan wajib diisi.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.max' => 'Ukuran file gambar maksimal 2048 KB (2 MB).',
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
            'gambar.max' => 'Ukuran file gambar maksimal 2048 KB (2 MB).',
        ]);

        $updateData = [];

        foreach (['title', 'description', 'status', 'reported_at'] as $field) {
            if (array_key_exists($field, $validated)) {
                $updateData[$field] = $validated[$field];
            }
        }

        $categoryId = $this->resolveCategoryId($request, false);
        if ($categoryId !== null) {
            $updateData['category_id'] = $categoryId;
        }

        $locationId = $this->resolveLocationId($request, false);
        if ($locationId !== null) {
            $updateData['location_id'] = $locationId;
        }

        $uploadedFile = $request->file('image') ?? $request->file('gambar');
        if ($uploadedFile) {
            $this->deleteStoredImage($report->image);
            $updateData['image'] = $uploadedFile->store('reports', 'public');
        }

        $oldStatus = $report->status;
        $report->update($updateData);

        if ($oldStatus !== $report->status) {
            ReportHistory::create([
                'report_id' => $report->id,
                'user_id' => $request->user()->id,
                'status' => $report->status,
                'note' => 'Status diperbarui melalui REST API',
            ]);
        }

        return response()->json([
            'message' => 'Berhasil',
            'data' => $report->load(['user:id,name,email,role', 'category:id,name', 'location:id,building,floor,room']),
        ], 200);
    }

    public function destroy(int $id): JsonResponse
    {
        $report = Report::find($id);

        if (!$report) {
            return response()->json([
                'message' => 'Laporan tidak ditemukan.',
            ], 404);
        }

        $this->deleteStoredImage($report->image);
        $report->delete();

        return response()->json([
            'message' => 'Laporan berhasil dihapus.',
        ], 200);
    }

    private function resolveCategoryId(Request $request, bool $required): ?int
    {
        if ($request->filled('category_id')) {
            return (int) $request->input('category_id');
        }

        if ($request->filled('category')) {
            $name = trim((string) $request->input('category'));
            if ($name !== '') {
                return Category::firstOrCreate(['name' => $name])->id;
            }
        }

        return $required ? Category::firstOrCreate(['name' => 'Umum'])->id : null;
    }

    private function resolveLocationId(Request $request, bool $required): ?int
    {
        if ($request->filled('location_id')) {
            return (int) $request->input('location_id');
        }

        if ($request->filled('location')) {
            $rawLocation = trim((string) $request->input('location'));
            if ($rawLocation !== '') {
                $parts = array_map('trim', explode(',', $rawLocation));
                $building = $parts[0] !== '' ? $parts[0] : '-';
                $floor = isset($parts[1]) && $parts[1] !== '' ? $parts[1] : null;
                $room = isset($parts[2]) ? trim(implode(', ', array_slice($parts, 2))) : null;
                if ($room === '') {
                    $room = null;
                }

                return Location::firstOrCreate([
                    'building' => $building,
                    'floor' => $floor,
                    'room' => $room,
                ])->id;
            }
        }

        return $required ? Location::firstOrCreate(['building' => '-', 'floor' => null, 'room' => null])->id : null;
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
