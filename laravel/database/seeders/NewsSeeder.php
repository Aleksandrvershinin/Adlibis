<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\News;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            News::create([
                'title' => "Новость #$i",
                'description' => "Описание новости #$i",
            ]);
        }
    }
}
