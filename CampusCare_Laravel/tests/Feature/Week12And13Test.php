<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Location;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class Week12And13Test extends TestCase
{
    use RefreshDatabase;

    private User $mahasiswa;
    private User $admin;
    private Category $category;
    private Location $location;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->mahasiswa = User::create([
            'name' => 'Mahasiswa Demo',
            'email' => '2024001@student.umm.ac.id',
            'password' => 'mahasiswa123',
            'role' => 'mahasiswa',
        ]);

        $this->admin = User::create([
            'name' => 'Admin Sarpras',
            'email' => 'admin@campuscare.id',
            'password' => 'admin123',
            'role' => 'admin',
        ]);

        $this->category = Category::create([
            'name' => 'AC & Pendingin',
            'description' => 'Masalah pendingin ruangan.',
        ]);

        $this->location = Location::create([
            'building' => 'Gedung B',
            'floor' => 'Lantai 3',
            'room' => 'Ruang 301',
        ]);
    }

    public function test_reports_table_has_image_column_and_stores_path_string(): void
    {
        $this->assertTrue(Schema::hasColumn('reports', 'image'));

        $report = Report::create([
            'user_id' => $this->mahasiswa->id,
            'category_id' => $this->category->id,
            'location_id' => $this->location->id,
            'title' => 'AC Tidak Dingin',
            'description' => 'Udara panas di ruang 301.',
            'image' => 'reports/sample.jpg',
            'status' => 'Menunggu',
            'reported_at' => now()->toDateString(),
        ]);

        $this->assertSame('reports/sample.jpg', $report->image);
        $this->assertStringEndsWith('/storage/reports/sample.jpg', (string) $report->image_url);
    }

    public function test_web_store_uploads_valid_image_saves_path_and_displays_on_index(): void
    {
        $image = UploadedFile::fake()->image('kerusakan.jpg', 600, 400)->size(500);

        $response = $this->post('/reports', [
            'user_id' => $this->mahasiswa->id,
            'category_id' => $this->category->id,
            'location_id' => $this->location->id,
            'title' => 'AC Bocor di Lab',
            'description' => 'Air menetes dari unit AC.',
            'status' => 'Menunggu',
            'reported_at' => now()->toDateString(),
            'image' => $image,
        ]);

        $response->assertRedirect(route('reports.index'));
        $response->assertSessionHas('success');

        $report = Report::latest('id')->first();
        $this->assertNotNull($report);
        $this->assertNotNull($report->image);
        $this->assertStringStartsWith('reports/', $report->image);
        Storage::disk('public')->assertExists($report->image);

        $indexResponse = $this->get('/reports');
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('storage/' . $report->image, false);
        $indexResponse->assertSee('AC Bocor di Lab');
    }

    public function test_web_store_rejects_missing_file_non_image_and_oversized_file(): void
    {
        $basePayload = [
            'user_id' => $this->mahasiswa->id,
            'category_id' => $this->category->id,
            'location_id' => $this->location->id,
            'title' => 'Uji Validasi File',
            'description' => 'Deskripsi uji.',
            'status' => 'Menunggu',
            'reported_at' => now()->toDateString(),
        ];

        // 1. Missing file (required)
        $this->from('/reports/create')
            ->post('/reports', $basePayload)
            ->assertRedirect('/reports/create')
            ->assertSessionHasErrors(['image']);

        // 2. Non-image PDF file (image rule)
        $pdf = UploadedFile::fake()->create('dokumen.pdf', 500, 'application/pdf');
        $this->from('/reports/create')
            ->post('/reports', array_merge($basePayload, ['image' => $pdf]))
            ->assertRedirect('/reports/create')
            ->assertSessionHasErrors(['image']);

        // 3. Oversized image > 2048 KB (max:2048)
        $largeImage = UploadedFile::fake()->image('besar.jpg')->size(3000);
        $this->from('/reports/create')
            ->post('/reports', array_merge($basePayload, ['image' => $largeImage]))
            ->assertRedirect('/reports/create')
            ->assertSessionHasErrors(['image']);

        $this->assertSame(0, Report::count());
    }

    public function test_web_update_and_delete_preserve_crud_and_clean_up_files(): void
    {
        $firstImage = UploadedFile::fake()->image('awal.jpg')->size(300);
        $this->post('/reports', [
            'user_id' => $this->mahasiswa->id,
            'category_id' => $this->category->id,
            'location_id' => $this->location->id,
            'title' => 'Proyektor Redup',
            'description' => 'Lampu proyektor mulai redup.',
            'status' => 'Menunggu',
            'reported_at' => now()->toDateString(),
            'image' => $firstImage,
        ])->assertRedirect(route('reports.index'));

        $report = Report::firstOrFail();
        $oldPath = $report->image;
        Storage::disk('public')->assertExists($oldPath);

        // Update without replacing image
        $this->put('/reports/' . $report->id, [
            'user_id' => $this->mahasiswa->id,
            'category_id' => $this->category->id,
            'location_id' => $this->location->id,
            'title' => 'Proyektor Mati Total',
            'description' => 'Sudah mati sepenuhnya.',
            'status' => 'Diproses',
            'reported_at' => now()->toDateString(),
        ])->assertRedirect(route('reports.index'));

        $report->refresh();
        $this->assertSame('Proyektor Mati Total', $report->title);
        $this->assertSame('Diproses', $report->status);
        $this->assertSame($oldPath, $report->image);
        Storage::disk('public')->assertExists($oldPath);

        // Update with a new image replaces old file
        $secondImage = UploadedFile::fake()->image('baru.png')->size(400);
        $this->put('/reports/' . $report->id, [
            'user_id' => $this->mahasiswa->id,
            'category_id' => $this->category->id,
            'location_id' => $this->location->id,
            'title' => 'Proyektor Diganti Foto',
            'description' => 'Foto baru terpasang.',
            'status' => 'Selesai',
            'reported_at' => now()->toDateString(),
            'image' => $secondImage,
        ])->assertRedirect(route('reports.index'));

        $report->refresh();
        $newPath = $report->image;
        $this->assertNotSame($oldPath, $newPath);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($newPath);

        // Delete removes record and file
        $this->delete('/reports/' . $report->id)->assertRedirect(route('reports.index'));
        $this->assertDatabaseMissing('reports', ['id' => $report->id]);
        Storage::disk('public')->assertMissing($newPath);
    }

    public function test_cors_allows_configured_frontend_origin_and_blocks_unlisted_origin(): void
    {
        $allowedOrigins = [
            'http://localhost:39',
            'http://localhost:0039',
            'http://localhost:24',
            'http://localhost:0024',
            'http://localhost:337',
            'http://localhost:0337',
            'http://localhost:3000',
        ];

        foreach ($allowedOrigins as $origin) {
            $preflightAllowed = $this->withHeaders([
                'Origin' => $origin,
                'Access-Control-Request-Method' => 'POST',
            ])->options('/api/reports');

            $preflightAllowed->assertHeader('Access-Control-Allow-Origin', $origin);

            $getAllowed = $this->withHeaders([
                'Origin' => $origin,
            ])->getJson('/api/reports');

            $getAllowed->assertStatus(200);
            $getAllowed->assertHeader('Access-Control-Allow-Origin', $origin);
        }

        foreach (['https://untrusted.example.com', 'http://localhost:9999'] as $blockedOrigin) {
            $getBlocked = $this->withHeaders([
                'Origin' => $blockedOrigin,
            ])->getJson('/api/reports');

            $getBlocked->assertStatus(200);
            $this->assertNull($getBlocked->headers->get('Access-Control-Allow-Origin'));
        }
    }

    public function test_public_read_and_jwt_protected_crud_with_file_upload_on_api(): void
    {
        // Public GET endpoints succeed without JWT
        $this->getJson('/api/categories')
            ->assertStatus(200)
            ->assertJsonFragment(['name' => 'AC & Pendingin']);

        $this->getJson('/api/reports')
            ->assertStatus(200)
            ->assertJsonStructure(['data', 'message']);

        // Protected endpoints require JWT
        $this->getJson('/api/me')->assertStatus(401);
        $this->postJson('/api/reports', ['title' => 'Test'])->assertStatus(401);
        $this->putJson('/api/reports/1', ['status' => 'Diproses'])->assertStatus(401);
        $this->deleteJson('/api/reports/1')->assertStatus(401);

        // Login with mahasiswa credentials
        $loginRes = $this->postJson('/api/login', [
            'email' => '2024001@student.umm.ac.id',
            'password' => 'mahasiswa123',
        ]);

        $loginRes->assertStatus(200)
            ->assertJsonStructure(['access_token', 'token_type', 'user']);

        $token = $loginRes->json('access_token');

        // Verify /api/me with Bearer token
        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/me')
            ->assertStatus(200)
            ->assertJsonPath('data.email', '2024001@student.umm.ac.id');

        // POST /api/reports with multipart/FormData image upload
        $apiImage = UploadedFile::fake()->image('api-upload.jpg', 500, 500)->size(600);
        $createRes = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->post('/api/reports', [
                'title' => 'Kabel Putus Lab Jaringan',
                'description' => 'Kabel LAN meja 4 terputus.',
                'category_id' => $this->category->id,
                'location' => 'Gedung A, Lantai 2, Lab Jaringan',
                'image' => $apiImage,
            ], ['Accept' => 'application/json']);

        $createRes->assertStatus(201)
            ->assertJsonPath('data.title', 'Kabel Putus Lab Jaringan');

        $reportId = $createRes->json('data.id');
        $storedPath = $createRes->json('data.image');
        $this->assertNotNull($storedPath);
        $this->assertStringStartsWith('reports/', $storedPath);
        Storage::disk('public')->assertExists($storedPath);

        // Public GET /api/reports returns newly created report with image_url
        $listRes = $this->getJson('/api/reports');
        $listRes->assertStatus(200);
        $this->assertStringContainsString('storage/' . $storedPath, (string) $listRes->json('data.0.image_url'));

        // PUT /api/reports/{id} updates status & title
        $updateRes = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->putJson('/api/reports/' . $reportId, [
                'title' => 'Kabel Putus (Sudah Dicek)',
                'status' => 'Diproses',
            ]);

        $updateRes->assertStatus(200)
            ->assertJsonPath('data.title', 'Kabel Putus (Sudah Dicek)')
            ->assertJsonPath('data.status', 'Diproses');

        // DELETE /api/reports/{id} deletes record & stored file
        $deleteRes = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->deleteJson('/api/reports/' . $reportId);

        $deleteRes->assertStatus(200);
        $this->assertDatabaseMissing('reports', ['id' => $reportId]);
        Storage::disk('public')->assertMissing($storedPath);
    }
}
