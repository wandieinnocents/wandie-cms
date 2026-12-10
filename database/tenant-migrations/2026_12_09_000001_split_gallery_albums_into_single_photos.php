<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Photo Gallery becomes one photo per item: each gallery_albums row is now a single photo
 * (cover_image holds it) and the Photo Categories act as the albums.
 *
 * Every photo of a multi-photo album becomes its own row in the album's category, with its
 * caption as the title. The album row itself keeps its first photo. The image files are
 * reused, not copied. The gallery_images rows are removed afterwards; the table is left in place.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! DB::getSchemaBuilder()->hasTable('gallery_images')) {
            return;
        }

        DB::transaction(function () {
            $slugs = DB::table('gallery_albums')->pluck('slug')->flip()->all();
            $uniqueSlug = function (string $title) use (&$slugs): string {
                $base = Str::slug($title) ?: 'photo';
                $slug = $base;
                for ($n = 2; isset($slugs[$slug]); $n++) {
                    $slug = $base.'-'.$n;
                }
                $slugs[$slug] = true;

                return $slug;
            };

            foreach (DB::table('gallery_albums')->orderBy('id')->get() as $album) {
                $images = DB::table('gallery_images')->where('gallery_album_id', $album->id)->orderBy('sort_order')->orderBy('id')->get();
                if ($images->isEmpty()) {
                    continue;
                }

                foreach ($images as $i => $image) {
                    $title = trim((string) $image->caption) ?: $album->title;
                    $row = [
                        'title' => $title,
                        'cover_image' => $image->file,
                        'sort_order' => ($album->sort_order * 100) + $i,
                        'updated_at' => now(),
                    ];

                    if ($i === 0) {
                        unset($slugs[$album->slug]);
                        DB::table('gallery_albums')->where('id', $album->id)->update($row + ['slug' => $uniqueSlug($title), 'description' => null]);
                    } else {
                        DB::table('gallery_albums')->insert($row + [
                            'slug' => $uniqueSlug($title),
                            'gallery_category_id' => $album->gallery_category_id,
                            'description' => null,
                            'is_active' => $album->is_active,
                            'created_by' => $image->created_by ?? $album->created_by,
                            'updated_by' => $album->updated_by,
                            'created_at' => $image->created_at ?? now(),
                            'deleted_at' => $album->deleted_at,
                        ]);
                    }
                }

                DB::table('gallery_images')->where('gallery_album_id', $album->id)->delete();
            }
        });
    }

    public function down(): void
    {
        // One-way: the photos stay as single items.
    }
};
