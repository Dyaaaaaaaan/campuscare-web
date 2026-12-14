<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasColumn('reports', 'image')) {
            $rows = DB::table('reports')
                ->whereNotNull('image')
                ->get(['id', 'image']);

            foreach ($rows as $row) {
                $value = (string) $row->image;

                if (str_starts_with($value, 'data:image/')) {
                    $newPath = null;
                    if (preg_match('/^data:image\/([a-zA-Z0-9+.-]+);base64,(.+)$/s', $value, $matches)) {
                        $binary = base64_decode($matches[2], true);
                        if ($binary !== false) {
                            $rawExt = strtolower($matches[1]);
                            $ext = match ($rawExt) {
                                'jpeg' => 'jpg',
                                'svg+xml' => 'svg',
                                'png', 'gif', 'webp', 'bmp' => $rawExt,
                                default => 'png',
                            };
                            $relPath = 'reports/legacy_' . $row->id . '.' . $ext;
                            Storage::disk('public')->put($relPath, $binary);
                            $newPath = $relPath;
                        }
                    }

                    DB::table('reports')
                        ->where('id', $row->id)
                        ->update(['image' => $newPath]);
                } elseif (strlen($value) > 255) {
                    DB::table('reports')
                        ->where('id', $row->id)
                        ->update(['image' => null]);
                }
            }

            Schema::table('reports', function (Blueprint $table) {
                $table->string('image')->nullable()->change();
            });
        } else {
            Schema::table('reports', function (Blueprint $table) {
                $table->string('image')->nullable()->after('description');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('reports', 'image')) {
            Schema::table('reports', function (Blueprint $table) {
                $table->longText('image')->nullable()->change();
            });
        }
    }
};
