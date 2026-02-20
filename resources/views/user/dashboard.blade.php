@extends('Layout')

@section('title', 'Dashboard - BlogManagement')

@section('nav-links')
    <span style="color: #667eea;">👤 {{ session('user_name') }}</span>
    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
        @csrf
        <button class="btn-primary">Logout</button>
    </form>
@endsection

@section('styles')
<style>
    .dashboard-container {
        display: grid;
        grid-template-columns: 250px 1fr;
        gap: 2rem;
        min-height: calc(100vh - 200px);
    }

    /* Sidebar Styles */
    .sidebar {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        height: fit-content;
        position: sticky;
        top: 100px;
        animation: slideInLeft 0.5s ease;
    }

    @keyframes slideInLeft {
        from {
            transform: translateX(-100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    .sidebar-header {
        text-align: center;
        padding-bottom: 1rem;
        border-bottom: 2px solid #f0f0f0;
        margin-bottom: 1rem;
    }

    .user-avatar {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea, #764ba2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        color: white;
        margin: 0 auto 1rem;
    }

    .user-name {
        font-size: 1.2rem;
        font-weight: bold;
        color: #333;
    }

    .user-email {
        font-size: 0.9rem;
        color: #666;
        margin-top: 0.3rem;
    }

    .sidebar-menu {
        list-style: none;
    }

    .sidebar-menu li {
        margin-bottom: 0.5rem;
    }

    .sidebar-menu button {
        width: 100%;
        padding: 0.8rem;
        background: transparent;
        border: none;
        border-radius: 10px;
        text-align: left;
        cursor: pointer;
        transition: all 0.3s;
        font-size: 1rem;
        color: #333;
    }

    .sidebar-menu button:hover, .sidebar-menu button.active {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        transform: translateX(5px);
    }

    /* Main Content */
    .main-content {
        animation: fadeIn 0.6s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    .content-section {
        display: none;
    }

    .content-section.active {
        display: block;
    }

    .section-header {
        background: white;
        padding: 1.5rem;
        border-radius: 15px;
        margin-bottom: 2rem;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }

    .section-header h2 {
        color: #333;
        font-size: 1.8rem;
    }

    /* Create Blog Form */
    .blog-form {
        background: white;
        padding: 2rem;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }

    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        color: #333;
        font-weight: 600;
    }

    .form-control {
        width: 100%;
        padding: 0.8rem 1rem;
        border: 2px solid #e0e0e0;
        border-radius: 10px;
        font-size: 1rem;
        transition: all 0.3s;
        font-family: inherit;
    }

    .form-control:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    textarea.form-control {
        min-height: 200px;
        resize: vertical;
    }

    .btn-publish {
        padding: 1rem 2rem;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-publish:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
    }

    /* My Blogs Grid */
    .blogs-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 1.5rem;
    }

    .blog-card {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        transition: all 0.3s;
        animation: cardAppear 0.6s ease;
    }

    @keyframes cardAppear {
        from {
            opacity: 0;
            transform: scale(0.9);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    .blog-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
    }

    .blog-image {
        width: 100%;
        height: 150px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 2.5rem;
    }

    .blog-content {
        padding: 1.5rem;
    }

    .blog-title {
        font-size: 1.2rem;
        font-weight: bold;
        margin-bottom: 0.5rem;
        color: #333;
    }

    .blog-date {
        color: #666;
        font-size: 0.9rem;
        margin-bottom: 1rem;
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
        padding: 3rem;
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }

    .no-blogs h3 {
        color: #333;
        margin-bottom: 1rem;
    }

    .no-blogs p {
        color: #666;
    }

    @media (max-width: 768px) {
        .dashboard-container {
            grid-template-columns: 1fr;
        }

        .sidebar {
            position: relative;
            top: 0;
        }

        .blogs-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<div class="dashboard-container">
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <div class="user-avatar">{{ substr($user->name, 0, 1) }}</div>
            <div class="user-name">{{ $user->name }}</div>
            <div class="user-email">{{ $user->email }}</div>
        </div>
        <ul class="sidebar-menu">
            <li><button class="menu-btn active" data-section="create">📝 Create Blog</button></li>
            <li><button class="menu-btn" data-section="my-blogs">📚 My Blogs</button></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Create Blog Section -->
        <div id="create" class="content-section active">
            <div class="section-header">
                <h2>✍️ Create New Blog</h2>
            </div>
            <div class="blog-form">
                <form method="POST" action="{{ route('blog.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="title">Blog Title</label>
                        <input type="text" id="title" name="title" class="form-control" 
                               placeholder="Enter an engaging title..." required>
                    </div>

                    <div class="form-group">
                        <label for="image">Upload Image (Optional)</label>
                        <div style="position: relative; border: 2px dashed #667eea; border-radius: 10px; padding: 2rem; text-align: center; cursor: pointer; transition: all 0.3s; background: #f8f9ff;" id="imageDropZone">
                            <input type="file" id="image" name="image" class="form-control" 
                                   placeholder="Select image" accept="image/*" 
                                   style="position: absolute; opacity: 0; width: 100%; height: 100%; cursor: pointer; top: 0; left: 0;">
                            <div style="pointer-events: none;">
                                <div style="font-size: 2rem; margin-bottom: 0.5rem;">📸</div>
                                <div style="color: #667eea; font-weight: 600;">Click or drag image here</div>
                                <div style="color: #999; font-size: 0.9rem; margin-top: 0.5rem;">Supports: JPG, PNG, GIF (Max 2MB)</div>
                            </div>
                        </div>
                        <div id="imagePreview" style="margin-top: 1rem; display: none;">
                            <img id="previewImg" src="" alt="Preview" style="max-width: 200px; border-radius: 10px;">
                            <button type="button" onclick="removeImage()" style="margin-top: 0.5rem; padding: 0.5rem 1rem; background: #e74c3c; color: white; border: none; border-radius: 5px; cursor: pointer;">Remove Image</button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="content">Content</label>
                        <textarea id="content" name="content" class="form-control" 
                                  placeholder="Share your thoughts..." required></textarea>
                    </div>

                    <button type="submit" class="btn-publish">🚀 Publish Blog</button>
                </form>
            </div>
        </div>

        <!-- My Blogs Section -->
        <div id="my-blogs" class="content-section">
            <div class="section-header">
                <h2>📚 My Published Blogs</h2>
            </div>
            
            @if($blogs->count() > 0)
                <div class="blogs-grid">
                    @foreach($blogs as $blog)
                        <div class="blog-card">
                            <div class="blog-image">
                                @if($blog->image)
                                    <img src="{{ $blog->image }}" alt="{{ $blog->title }}" 
                                         style="width: 100%; height: 100%; object-fit: cover;">
                                @else
                                    📰
                                @endif
                            </div>
                            <div class="blog-content">
                                <div class="blog-title">{{ $blog->title }}</div>
                                <div class="blog-date">🕒 {{ $blog->created_at->diffForHumans() }}</div>
                                <div class="blog-text">{{ $blog->content }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="no-blogs">
                    <h3>No blogs yet</h3>
                    <p>Start writing your first blog!</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Sidebar menu navigation
    document.querySelectorAll('.menu-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            // Remove active class from all buttons
            document.querySelectorAll('.menu-btn').forEach(b => b.classList.remove('active'));
            
            // Add active class to clicked button
            this.classList.add('active');
            
            // Hide all sections
            document.querySelectorAll('.content-section').forEach(section => {
                section.classList.remove('active');
            });
            
            // Show selected section
            const sectionId = this.getAttribute('data-section');
            document.getElementById(sectionId).classList.add('active');
        });
    });

    // Image upload preview and drag-drop
    const imageInput = document.getElementById('image');
    const imageDropZone = document.getElementById('imageDropZone');
    const imagePreview = document.getElementById('imagePreview');
    const previewImg = document.getElementById('previewImg');

    // File selection
    imageInput.addEventListener('change', function(e) {
        handleImageSelect(this.files[0]);
    });

    // Drag and drop
    imageDropZone.addEventListener('dragover', function(e) {
        e.preventDefault();
        e.stopPropagation();
        this.style.borderColor = '#667eea';
        this.style.background = '#e8ecff';
    });

    imageDropZone.addEventListener('dragleave', function(e) {
        e.preventDefault();
        e.stopPropagation();
        this.style.borderColor = '#667eea';
        this.style.background = '#f8f9ff';
    });

    imageDropZone.addEventListener('drop', function(e) {
        e.preventDefault();
        e.stopPropagation();
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            imageInput.files = files;
            handleImageSelect(files[0]);
        }
    });

    function handleImageSelect(file) {
        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                imagePreview.style.display = 'block';
                imageDropZone.style.borderColor = '#27ae60';
                imageDropZone.style.background = '#f0fff4';
            };
            reader.readAsDataURL(file);
        } else {
            alert('Please select a valid image file');
        }
    }

    function removeImage() {
        imageInput.value = '';
        imagePreview.style.display = 'none';
        imageDropZone.style.borderColor = '#667eea';
        imageDropZone.style.background = '#f8f9ff';
    }
</script>
@endsection
