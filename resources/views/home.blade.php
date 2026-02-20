@extends('layout')

@section('title', 'Home - BlogManagement')

@section('nav-links')
    <a href="{{ route('register') }}">Register</a>
    <a href="{{ route('login') }}">Login</a>
    <a href="{{ route('admin.login') }}">Admin</a>
@endsection

@section('styles')
<style>
    .hero {
        text-align: center;
        padding: 3rem 1rem;
        color: white;
        animation: fadeIn 1s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .hero h1 {
        font-size: 3rem;
        margin-bottom: 1rem;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
    }

    .hero p {
        font-size: 1.2rem;
        opacity: 0.9;
    }

    .blogs-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
        gap: 2rem;
        margin-top: 2rem;
    }

    .blog-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
        animation: cardAppear 0.6s ease;
    }

    @keyframes cardAppear {
        from {
            opacity: 0;
            transform: translateY(30px) scale(0.9);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .blog-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
    }

    .blog-image {
        width: 100%;
        height: 200px;
        object-fit: cover;
        background: linear-gradient(135deg, #667eea, #764ba2);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 3rem;
    }

    .blog-content {
        padding: 1.5rem;
    }

    .blog-title {
        font-size: 1.5rem;
        font-weight: bold;
        margin-bottom: 0.5rem;
        color: #333;
    }

    .blog-meta {
        display: flex;
        justify-content: space-between;
        color: #666;
        font-size: 0.9rem;
        margin-bottom: 1rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid #eee;
    }

    .blog-text {
        color: #555;
        line-height: 1.6;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .no-blogs {
        text-align: center;
        color: white;
        font-size: 1.2rem;
        padding: 3rem;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 15px;
        backdrop-filter: blur(10px);
    }

    .simple-footer {
        text-align: center;
        color: rgba(255, 255, 255, 0.8);
        font-size: 0.85rem;
        padding: 1rem 0;
        margin-top: 2rem;
    }

    .simple-footer a {
        color: #fff;
        text-decoration: none;
    }

    .simple-footer a:hover {
        text-decoration: underline;
    }

    @media (max-width: 768px) {
        .hero h1 {
            font-size: 2rem;
        }

        .blogs-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<div class="hero">
    <h1>📝 Welcome to BlogManagementsystem</h1>
    <p>Discover amazing stories from our community</p>
</div>

<div class="blogs-grid">
    @forelse($blogs as $index => $blog)
        <a href="{{ route('blog.show', $blog->id) }}" style="text-decoration: none; color: inherit;">
            <div class="blog-card" style="animation-delay: {{ $index * 0.1 }}s">
                <div class="blog-image">
                    @if($blog->image)
                        <img src="{{ $blog->image }}" alt="{{ $blog->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        📰
                    @endif
                </div>
                <div class="blog-content">
                    <div class="blog-title">{{ $blog->title }}</div>
                    <div class="blog-meta">
                        <span>👤 {{ $blog->user->name }}</span>
                        <span>🕒 {{ $blog->created_at->diffForHumans() }}</span>
                    </div>
                    <div class="blog-text">{{ $blog->content }}</div>
                </div>
            </div>
        </a>
    @empty
        <div class="no-blogs" style="grid-column: 1 / -1;">
            <h2>No blogs published yet</h2>
            <p>Be the first to share your story!</p>
        </div>
    @endforelse
</div>

<div class="simple-footer">
    📧 <a href="mailto:Sangeetharoka41@gmail.com">Sangeetharoka41@gmail.com</a> | 📱 <a href="tel:+9779713478474">+977 9713478474</a> | 💬 <a href="https://wa.me/9779744591363" target="_blank">+977 9744591363</a>
</div>
@endsection