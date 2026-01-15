<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\VideoPost;

class VideoPostSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            VideoPost::create([
                'title' => "Видео #$i",
                'description' => "Описание видео #$i",
            ]);
        }
    }
}
