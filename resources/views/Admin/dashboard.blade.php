@extends('layout')

@section('title', 'Admin Dashboard - BlogManagement')

@section('nav-links')
    <span style="color: #e74c3c;">🛡️ Admin: {{ session('admin_name') }}</span>
    <form method="POST" action="{{ route('admin.logout') }}" style="display: inline;">
        @csrf
        <button class="btn-primary" style="background: linear-gradient(135deg, #e74c3c, #c0392b);">Logout</button>
    </form>
@endsection

@section('styles')
<style>
    .admin-container {
        display: grid;
        grid-template-columns: 250px 1fr;
        gap: 2rem;
        min-height: calc(100vh - 200px);
    }

    .sidebar {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        height: fit-content;
        position: sticky;
        top: 100px;
        animation: slideInLeft 0.5s ease;
        border-left: 4px solid #e74c3c;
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

    .admin-badge {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: linear-gradient(135deg, #e74c3c, #c0392b);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        color: white;
        margin: 0 auto 1rem;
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
        background: linear-gradient(135deg, #e74c3c, #c0392b);
        color: white;
        transform: translateX(5px);
    }

    .main-content {
        animation: fadeIn 0.6s ease;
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
        border-left: 4px solid #e74c3c;
    }

    .section-header h2 {
        color: #333;
        font-size: 1.8rem;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: white;
        padding: 1.5rem;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        text-align: center;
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

    .stat-card:hover {
        transform: translateY(-5px);
    }

    .stat-icon {
        font-size: 2.5rem;
        margin-bottom: 0.5rem;
    }

    .stat-value {
        font-size: 2rem;
        font-weight: bold;
        color: #333;
    }

    .stat-label {
        color: #666;
        margin-top: 0.5rem;
    }

    .table-container {
        background: white;
        border-radius: 15px;
        padding: 1.5rem;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        overflow-x: auto;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th {
        background: #f8f9fa;
        padding: 1rem;
        text-align: left;
        font-weight: 600;
        color: #333;
        border-bottom: 2px solid #e0e0e0;
    }

    td {
        padding: 1rem;
        border-bottom: 1px solid #f0f0f0;
        color: #555;
    }

    tr:hover {
        background: #f8f9fa;
    }

    .action-btn {
        padding: 0.4rem 0.8rem;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 0.9rem;
        margin-right: 0.5rem;
        transition: all 0.3s;
    }

    .btn-edit {
        background: #3498db;
        color: white;
    }

    .btn-edit:hover {
        background: #2980b9;
        transform: translateY(-2px);
    }

    .btn-delete {
        background: #e74c3c;
        color: white;
    }

    .btn-delete:hover {
        background: #c0392b;
        transform: translateY(-2px);
    }

    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        z-index: 2000;
        animation: fadeIn 0.3s ease;
    }

    .modal.active {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .modal-content {
        background: white;
        padding: 2rem;
        border-radius: 15px;
        max-width: 500px;
        width: 90%;
        animation: slideUp 0.3s ease;
    }

    @keyframes slideUp {
        from {
            transform: translateY(50px);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    .modal-header {
        font-size: 1.5rem;
        font-weight: bold;
        margin-bottom: 1rem;
        color: #333;
    }

    .form-group {
        margin-bottom: 1rem;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 600;
        color: #333;
    }

    .form-control {
        width: 100%;
        padding: 0.8rem;
        border: 2px solid #e0e0e0;
        border-radius: 10px;
        font-size: 1rem;
        font-family: inherit;
    }

    .form-control:focus {
        outline: none;
        border-color: #e74c3c;
    }

    textarea.form-control {
        min-height: 150px;
        resize: vertical;
    }

    .modal-actions {
        display: flex;
        gap: 1rem;
        margin-top: 1.5rem;
    }

    .btn-save {
        flex: 1;
        padding: 0.8rem;
        background: #27ae60;
        color: white;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        font-weight: 600;
    }

    .btn-save:hover {
        background: #229954;
    }

    .btn-cancel {
        flex: 1;
        padding: 0.8rem;
        background: #95a5a6;
        color: white;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        font-weight: 600;
    }

    .btn-cancel:hover {
        background: #7f8c8d;
    }

    @media (max-width: 768px) {
        .admin-container {
            grid-template-columns: 1fr;
        }

        .sidebar {
            position: relative;
            top: 0;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }

        table {
            font-size: 0.9rem;
        }

        th, td {
            padding: 0.5rem;
        }
    }
</style>
@endsection

@section('content')
<div class="admin-container">
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <div class="admin-badge">🛡️</div>
            <div style="font-weight: bold; color: #333;">Admin Panel</div>
        </div>
        <ul class="sidebar-menu">
            <li><button class="menu-btn active" data-section="overview">📊 Overview</button></li>
            <li><button class="menu-btn" data-section="blogs">📝 Manage Blogs</button></li>
            <li><button class="menu-btn" data-section="users">👥 Users</button></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Overview Section -->
        <div id="overview" class="content-section active">
            <div class="section-header">
                <h2>📊 Dashboard Overview</h2>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">📝</div>
                    <div class="stat-value">{{ $blogs->count() }}</div>
                    <div class="stat-label">Total Blogs</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">👥</div>
                    <div class="stat-value">{{ $users->count() }}</div>
                    <div class="stat-label">Total Users</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">🆕</div>
                    <div class="stat-value">{{ $recentUsers->count() }}</div>
                    <div class="stat-label">New Users</div>
                </div>
            </div>

            <div class="table-container">
                <h3 style="margin-bottom: 1rem; color: #333;">Recent Users</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Joined</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentUsers as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->created_at->diffForHumans() }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Blogs Section -->
        <div id="blogs" class="content-section">
            <div class="section-header">
                <h2>📝 Manage Blogs</h2>
            </div>
            
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Published</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($blogs as $blog)
                        <tr>
                            <td>{{ $blog->id }}</td>
                            <td>{{ Str::limit($blog->title, 50) }}</td>
                            <td>{{ $blog->user->name }}</td>
                            <td>{{ $blog->created_at->format('M d, Y') }}</td>
                            <td>
                                <button class="action-btn btn-edit" onclick="editBlog({{ $blog->id }}, '{{ addslashes($blog->title) }}', '{{ addslashes($blog->content) }}')">
                                    ✏️ Edit
                                </button>
                                <button class="action-btn btn-delete" onclick="deleteBlog({{ $blog->id }})">
                                    🗑️ Delete
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Users Section -->
        <div id="users" class="content-section">
            <div class="section-header">
                <h2>👥 Registered Users</h2>
            </div>
            
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Blogs Count</th>
                            <th>Joined</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->blogs->count() }}</td>
                            <td>{{ $user->created_at->diffForHumans() }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Edit Blog Modal -->
<div id="editModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">✏️ Edit Blog</div>
        <form id="editForm">
            <input type="hidden" id="editBlogId">
            <div class="form-group">
                <label for="editTitle">Title</label>
                <input type="text" id="editTitle" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="editContent">Content</label>
                <textarea id="editContent" class="form-control" required></textarea>
            </div>
            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="closeEditModal()">Cancel</button>
                <button type="submit" class="btn-save">Save Changes</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Menu navigation
    document.querySelectorAll('.menu-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.menu-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            document.querySelectorAll('.content-section').forEach(section => {
                section.classList.remove('active');
            });
            
            const sectionId = this.getAttribute('data-section');
            document.getElementById(sectionId).classList.add('active');
        });
    });

    // CSRF Token
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    // Edit Blog
    function editBlog(id, title, content) {
        document.getElementById('editBlogId').value = id;
        document.getElementById('editTitle').value = title;
        document.getElementById('editContent').value = content;
        document.getElementById('editModal').classList.add('active');
    }

    function closeEditModal() {
        document.getElementById('editModal').classList.remove('active');
    }

    document.getElementById('editForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const id = document.getElementById('editBlogId').value;
        const title = document.getElementById('editTitle').value;
        const content = document.getElementById('editContent').value;

        try {
            const response = await fetch(`/admin/blog/${id}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({ title, content })
            });

            if (response.ok) {
                alert('Blog updated successfully!');
                location.reload();
            }
        } catch (error) {
            alert('Error updating blog');
        }
    });

    // Delete Blog
    async function deleteBlog(id) {
        if (!confirm('Are you sure you want to delete this blog?')) return;

        try {
            const response = await fetch(`/admin/blog/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                }
            });

            if (response.ok) {
                alert('Blog deleted successfully!');
                location.reload();
            }
        } catch (error) {
            alert('Error deleting blog');
        }
    }

    // Close modal on outside click
    document.getElementById('editModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeEditModal();
        }
    });
</script>
@endsection
