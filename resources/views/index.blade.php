@extends('layouts.app')

@section('content')
  
   <header class="bg-primary text-white text-center py-5 shadow-sm">
    <div class="container">
        <h1 class="display-4 fw-bold">Відкривай світ разом з Travel Blog!</h1>
        <p class="lead">Твій путівник у незабутні подорожі: від Риму до Токіо</p>
    </div>
</header>

    <div class="container my-5">
        <div class="row">
            @forelse ($posts as $post)
                <div class="col-md-4">
                    <div class="card h-100">
                        <img src="{{ $post->image ? asset($post->image) : 'https://via.placeholder.com/350x200' }}" 
     class="card-img-top" alt="{{ $post->title }}" style="height: 200px; object-fit: cover;">
                        <div class="card-body">
                            <h5 class="card-title">{{ $post->title }}</h5>
                            <p class="card-text">{{ Str::limit($post->content, 100) }}</p>
                            <a href="{{ route('blog.show', $post->id) }}" class="btn btn-primary">Читати</a>
                        </div>
                    </div>
                </div>
            @empty
                <p>Поки немає доступних подорожей.</p>
            @endforelse
        </div>
    </div>

@endsection
