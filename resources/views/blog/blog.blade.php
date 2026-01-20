@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="my-4">Блог</h1>

    <form action="{{ route('blog.index') }}" method="GET" class="mb-4">
        <select name="category" onchange="this.form.submit()" class="form-select">
            <option value="">Всі категорії</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </form>

    <div class="row">
    @forelse ($posts as $post)
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                @if($post->image)
                    {{-- ВИПРАВЛЕНО: використовуємо asset($post->image), бо шлях 'images/' вже є в базі --}}
                    <img src="{{ asset($post->image) }}" 
                         alt="{{ $post->title }}" 
                         class="card-img-top" 
                         style="height: 200px; object-fit: cover;">
                @else
                    <img src="https://via.placeholder.com/350x200" class="card-img-top" alt="No image">
                @endif

                <div class="card-body d-flex flex-column">
                    <h5 class="card-title">{{ $post->title }}</h5>
                    <p class="card-text flex-grow-1">
                        {{ Str::limit($post->content, 100) }}
                    </p>
                    
                    <div class="d-flex gap-2 mt-auto">
                        <a href="{{ route('blog.show', $post->id)}}" class="btn btn-primary">Читати</a>

                        {{-- Кнопки керування доступні тільки після входу --}}
                        @auth
                            <a href="{{ route('blog.edit', $post->id) }}" class="btn btn-warning">✏️</a>
                            
                            <form action="{{ route('blog.destroy', $post->id) }}" method="POST" onsubmit="return confirm('Видалити цей пост?')">
                                @csrf
                                @method('DELETE') {{-- ВИПРАВЛЕНО: додано метод DELETE --}}
                                <button type="submit" class="btn btn-danger">🗑️</button>
                            </form>
                        @endauth
                    </div>
                </div>

                <div class="card-footer text-muted small">
                    Теги:   
                    @foreach ($post->tags as $tag)
                        <span class="badge bg-light text-dark border">{{ $tag->name }}</span>
                    @endforeach
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <p class="text-center">Постів немає</p>
        </div>
    @endforelse
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $posts->appends(request()->input())->links() }}
    </div>
</div>
@endsection