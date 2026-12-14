<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $staticUrls = [
            [
                'loc' => route('reports.index'),
                'changefreq' => 'daily',
                'priority' => '1.0',
            ],
            [
                'loc' => route('categories.index'),
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ],
            [
                'loc' => route('locations.index'),
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ],
            [
                'loc' => route('report-histories.index'),
                'changefreq' => 'daily',
                'priority' => '0.7',
            ],
        ];

        $reports = Report::latest('updated_at')->get();

        $xml = ['<?xml version="1.0" encoding="UTF-8"?>'];
        $xml[] = '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        foreach ($staticUrls as $item) {
            $xml[] = '  <url>';
            $xml[] = '    <loc>' . e($item['loc']) . '</loc>';
            $xml[] = '    <changefreq>' . $item['changefreq'] . '</changefreq>';
            $xml[] = '    <priority>' . $item['priority'] . '</priority>';
            $xml[] = '  </url>';
        }

        foreach ($reports as $report) {
            $xml[] = '  <url>';
            $xml[] = '    <loc>' . e(route('reports.show', $report->seo_slug)) . '</loc>';
            if ($report->updated_at) {
                $xml[] = '    <lastmod>' . $report->updated_at->toAtomString() . '</lastmod>';
            }
            $xml[] = '    <changefreq>weekly</changefreq>';
            $xml[] = '    <priority>0.6</priority>';
            $xml[] = '  </url>';
        }

        $xml[] = '</urlset>';

        return response(implode("\n", $xml) . "\n", 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }
}
