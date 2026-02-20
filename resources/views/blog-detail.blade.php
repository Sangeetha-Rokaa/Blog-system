@extends('layout')

@section('title', $blog->title . ' - BlogManagement')

@section('nav-links')
    <a href="{{ route('home') }}">Home</a>
    @if(session('user_id'))
        <a href="{{ route('user.dashboard') }}">Dashboard</a>
        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    @else
        <a href="{{ route('register') }}">Register</a>
        <a href="{{ route('login') }}">Login</a>
    @endif
@endsection

@section('styles')
<style>
    .blog-detail-container {
        max-width: 900px;
        margin: 0 auto;
        padding: 2rem 1rem;
        animation: fadeIn 0.6s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .blog-detail-header {
        margin-bottom: 2rem;
    }

    .blog-detail-title {
        font-size: 2.5rem;
        font-weight: bold;
        color: #333;
        margin-bottom: 1rem;
    }

    .blog-detail-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        border-radius: 10px;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .blog-detail-meta-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .blog-detail-image {
        width: 100%;
        height: 400px;
        object-fit: cover;
        border-radius: 15px;
        margin-bottom: 2rem;
        box-shadow: 0 5px 20px rgba(0,0,0,0.2);
    }

    .blog-detail-content {
        background: white;
        padding: 2rem;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        line-height: 1.8;
        font-size: 1.1rem;
        color: #555;
        word-wrap: break-word;
        white-space: pre-wrap;
    }

    .back-button {
        display: inline-block;
        margin-bottom: 2rem;
        padding: 0.75rem 1.5rem;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        text-decoration: none;
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    .back-button:hover {
        transform: translateX(-5px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    }

    @media (max-width: 768px) {
        .blog-detail-title {
            font-size: 1.8rem;
        }

        .blog-detail-image {
            height: 250px;
        }

        .blog-detail-content {
            padding: 1.5rem;
        }

        .blog-detail-meta {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>
@endsection

@section('content')
<div class="blog-detail-container">
    <a href="{{ route('home') }}" class="back-button">← Back to Home</a>

    <div class="blog-detail-header">
        <h1 class="blog-detail-title">{{ $blog->title }}</h1>
        <div class="blog-detail-meta">
            <div class="blog-detail-meta-item">
                <span>👤 Author:</span>
                <strong>{{ $blog->user->name }}</strong>
            </div>
            <div class="blog-detail-meta-item">
                <span>📅 Published:</span>
                <strong>{{ $blog->created_at->format('M d, Y') }}</strong>
            </div>
            <div class="blog-detail-meta-item">
                <span>🕒</span>
                <strong>{{ $blog->created_at->diffForHumans() }}</strong>
            </div>
        </div>
    </div>

    @if($blog->image)
        <img src="{{ $blog->image }}" alt="{{ $blog->title }}" class="blog-detail-image">
    @endif

    <div class="blog-detail-content">
        {{ $blog->content }}
    </div>
</div>
@endsection
