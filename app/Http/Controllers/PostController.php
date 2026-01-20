<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;

class PostController extends Controller
{
public function index(Request $request)
{
    $selectedCategory = $request->input('category'); 
    $categories = Category::all(); 

    $query = Post::with(['category', 'tags']);

    // Якщо обрано категорію
    if ($selectedCategory) {
        // Отримуємо назву категорії для перевірки
        $categoryName = Category::find($selectedCategory)?->name;

        if ($categoryName === 'Travel') {
            // Шукаємо пости, які мають тег 'Travel'
            $query->whereHas('tags', function($q) {
                $q->where('name', 'Travel');
            });
        } else {
            // Звичайна фільтрація за ID категорії
            $query->where('category_id', $selectedCategory);
        }
    }

    $posts = $query->latest()->paginate(10);

    // ВАЖЛИВО: Виправляємо шлях до view на 'blog.blog'
    return view('blog.blog', compact('posts', 'categories', 'selectedCategory'));
}

    public function create(){
        $categories = Category::all();
        $tags = Tag::all();
        return view('blog.create', compact('categories', 'tags'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image',
            'tags' => 'nullable|array',
            'new_tags' => 'nullable|string'
        ]);
    
        $post = new Post($request->only('title', 'content', 'category_id'));
        
        if ($request->hasFile('image')) {
            $post->image = $request->file('image')->store('images', 'public');
        }
    
        $post->save();
    
        // Об'єднуємо обрані та нові теги
        $tagIds = $request->tags ?? [];
    
        if ($request->new_tags) {
            $newTags = explode(',', $request->new_tags);
            foreach ($newTags as $tag) {
                $tag = trim($tag);
                if (!empty($tag)) {
                    $tagModel = Tag::firstOrCreate(['name' => $tag]);
                    $tagIds[] = $tagModel->id;
                }
            }
        }
    
        $post->tags()->sync($tagIds);
    
        return redirect()->route('blog.index');
    }

    public function show($id){
        $post = Post::with('category', 'tags', 'comments')->findOrFail($id);
        return view('blog.show', compact('post'));
    }

    public function edit($id){
        if (!auth()->check()) {
        return redirect()->route('login');
    }
    
    $post = Post::findOrFail($id);
        $post = Post::findOrFail($id);
        $categories = Category::all();
        $tags = Tag::all();
        return view('blog.edit', compact('post', 'categories', 'tags'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image',
            'tags' => 'nullable|array',
            'new_tags' => 'nullable|string'
        ]);

        $post = Post::findOrFail($id);
        $post->update($request->only('title', 'content', 'category_id'));

        if($request->hasFile('image')){
            if ($post->image && Storage::disk('public')->exists($post->image)) {
                Storage::disk('public')->delete($post->image);
            }
            $post->image = $request->file('image')->store('images', 'public');
            $post->save();
        }

        // Синхронізація тегів при оновленні
        $tagIds = $request->tags ?? [];

        if ($request->new_tags) {
            $newTags = explode(',', $request->new_tags);
            foreach ($newTags as $tag) {
                $tag = trim($tag);
                if (!empty($tag)) {
                    $tagModel = Tag::firstOrCreate(['name' => $tag]);
                    $tagIds[] = $tagModel->id;
                }
            }
        }

        $post->tags()->sync($tagIds);

        return redirect()->route('blog.index');
    }

    public function destroy($id)
    {
        $post = Post::findOrFail($id);
        
        if ($post->image) {
            Storage::disk('public')->delete($post->image);
        }
        
        $post->delete();
        return redirect()->route('blog.index');
    }
}