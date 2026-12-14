<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Location;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Week14SeoOptimizationTest extends TestCase
{
    use RefreshDatabase;

    private Report $report;

    protected function setUp(): void
    {
        parent::setUp();

        $user = User::create([
            'name' => 'Mahasiswa Demo',
            'email' => '2024001@student.umm.ac.id',
            'password' => 'mahasiswa123',
            'role' => 'mahasiswa',
        ]);

        $category = Category::create([
            'name' => 'AC & Pendingin',
            'description' => 'Masalah pendingin ruangan.',
        ]);

        $location = Location::create([
            'building' => 'Gedung B',
            'floor' => 'Lantai 3',
            'room' => 'Ruang 301',
        ]);

        $this->report = Report::create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'location_id' => $location->id,
            'title' => 'AC Ruang 301 Bocor',
            'description' => 'Air menetes dari unit AC di ruang kelas.',
            'image' => 'reports/ac-bocor.webp',
            'status' => 'Diproses',
            'reported_at' => now()->toDateString(),
        ]);
    }

    public function test_pages_have_unique_metadata_canonical_and_semantic_html(): void
    {
        $routes = [
            '/' => 'Daftar Laporan Fasilitas Kampus | CampusCare',
            '/reports' => 'Daftar Laporan Fasilitas Kampus | CampusCare',
            '/categories' => 'Kategori Fasilitas Kampus | CampusCare',
            '/locations' => 'Lokasi Gedung & Ruangan Kampus | CampusCare',
            '/report-histories' => 'Riwayat Status Laporan | CampusCare',
            '/reports/create' => 'Tambah Laporan Baru | CampusCare',
            '/laporan/' . $this->report->seo_slug => 'AC Ruang 301 Bocor | CampusCare',
        ];

        foreach ($routes as $uri => $expectedTitle) {
            $response = $this->get($uri);
            $response->assertStatus(200);
            $response->assertSee('<title>' . e($expectedTitle) . '</title>', false);
            $response->assertSee('<meta name="description"', false);
            $response->assertSee('<link rel="canonical"', false);
            $response->assertSee('<header>', false);
            $response->assertSee('<nav aria-label="Navigasi utama">', false);
            $response->assertSee('<main>', false);
            $response->assertSee('<footer class="site-footer">', false);
            $response->assertSee('<h1', false);
        }

        // /reports should canonicalize to / (reports.index) to avoid duplicate indexing
        $reportsAlias = $this->get('/reports');
        $reportsAlias->assertSee('<link rel="canonical" href="' . route('reports.index') . '">', false);
    }

    public function test_descriptive_slug_url_resolves_and_redirects_outdated_slugs(): void
    {
        $this->assertSame('ac-ruang-301-bocor-' . $this->report->id, $this->report->seo_slug);

        $response = $this->get('/laporan/' . $this->report->seo_slug);
        $response->assertStatus(200);
        $response->assertSee('AC Ruang 301 Bocor');
        $response->assertSee('alt="Foto bukti laporan: AC Ruang 301 Bocor"', false);

        $oldSlugResponse = $this->get('/laporan/judul-lama-' . $this->report->id);
        $oldSlugResponse->assertStatus(301);
        $oldSlugResponse->assertRedirect(route('reports.show', $this->report->seo_slug));
    }

    public function test_reports_index_images_have_alt_dimensions_and_lazy_loading(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('alt="Foto bukti laporan: AC Ruang 301 Bocor"', false);
        $response->assertSee('width="42"', false);
        $response->assertSee('height="42"', false);
        $response->assertSee('loading="lazy"', false);
        $response->assertSee(route('reports.show', $this->report->seo_slug), false);
    }

    public function test_sitemap_xml_and_robots_txt_are_valid_and_accessible(): void
    {
        $sitemap = $this->get('/sitemap.xml');
        $sitemap->assertStatus(200);
        $this->assertStringContainsString('application/xml', (string) $sitemap->headers->get('Content-Type'));
        $sitemap->assertSee('<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', false);
        $sitemap->assertSee(route('reports.index'), false);
        $sitemap->assertSee(route('reports.show', $this->report->seo_slug), false);

        $robotsPath = public_path('robots.txt');
        $this->assertFileExists($robotsPath);
        $robotsContent = file_get_contents($robotsPath);
        $this->assertStringContainsString('User-agent: *', $robotsContent);
        $this->assertStringContainsString('Allow: /', $robotsContent);
        $this->assertStringContainsString('Sitemap:', $robotsContent);
    }
}
