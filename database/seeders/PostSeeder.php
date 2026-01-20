<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        
        $europe = Category::where('name', 'Європа')->first();
        if ($europe) {
            $post = Post::create([
                'title' => 'Моя подорож до Риму',
                'content' => 'Рим — це неймовірне місто з багаторівневою історією, де кожен камінь дихає минулим...',
                'category_id' => $europe->id,
                'image' => 'images/rome.jpg' 
            ]);
            
            $post->tags()->attach([1, 2]);
        }

        
        $asia = Category::where('name', 'Азія')->first();
        if ($asia) {
            $post = Post::create([
                'title' => 'Нічний Токіо: місто майбутнього',
                'content' => 'Японія вражає своїм поєднанням хмарочосів та стародавніх храмів. Токіо ніколи не спить...',
                'category_id' => $asia->id,
                'image' => 'images/tokyo.jpg'
            ]);
            $post->tags()->attach([1, 3]); 
        }

        
        $tips = Category::where('name', 'Поради мандрівникам')->first();
        if ($tips) {
            $post = Post::create([
                'title' => '10 лайфхаків для пакування валізи',
                'content' => 'Як вмістити все необхідне у ручну поклажу та не переплачувати в аеропорту...',
                'category_id' => $tips->id,
                'image' => 'images/tips.jpg'
            ]);
            $post->tags()->attach([4]); 
        }

      
        $budget = Category::where('name', 'Бюджетні поїздки')->first();
        if ($budget) {
            $post = Post::create([
                'title' => 'Європа за копійки: мій досвід',
                'content' => 'Подорож до Кракова та Праги може бути дешевшою, ніж ви думаєте. Розповідаю про ціни...',
                'category_id' => $budget->id,
                'image' => 'images/budget.jpg'
            ]);
            $post->tags()->attach([1, 5]); 
        }
    }
}