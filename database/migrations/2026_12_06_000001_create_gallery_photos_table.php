<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gallery_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('gallery_id')->constrained('galleries')->cascadeOnDelete();
            $table->string('image_path');
            $table->integer('order')->default(0);
            $table->timestamps();
        });

        // Backfill existing gallery records so every activity has at least its cover photo in gallery_photos
        $now = now();
        $galleries = DB::table('galleries')->select('id', 'image_path', 'created_at', 'updated_at')->get();
        foreach ($galleries as $gallery) {
            if (! empty($gallery->image_path)) {
                DB::table('gallery_photos')->insert([
                    'gallery_id' => $gallery->id,
                    'image_path' => $gallery->image_path,
                    'order' => 0,
                    'created_at' => $gallery->created_at ?? $now,
                    'updated_at' => $gallery->updated_at ?? $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('gallery_photos');
    }
};
