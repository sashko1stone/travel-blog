<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tag;

class TagSeeder extends Seeder
{
    public function run(): void
    {
        
        $tags = ['Travel', 'Rome', 'Japan', 'Lifehacks', 'Budget'];

        foreach ($tags as $tagName) {
            Tag::create(['name' => $tagName]);
        }
    }
}