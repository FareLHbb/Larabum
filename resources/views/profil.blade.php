<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ auth()->user()->name }} • Larabum</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        }

        body {
            background-color: #fafafa;
            color: #262626;
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 245px;
            background-color: #fff;
            border-right: 1px solid #dbdbdb;
            padding: 20px 12px;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            z-index: 100;
        }

        .logo {
            display: flex;
            align-items: center;
            font-size: 24px;
            font-weight: 700;
            text-decoration: none;
            color: #262626;
            padding: 12px;
            margin-bottom: 30px;
        }

        .logo img {
            width: 32px;
            height: 32px;
            margin-right: 12px;
            border-radius: 8px;
            object-fit: cover;
        }

        .logo span {
            background: linear-gradient(45deg, #405DE6, #5B51D8, #833AB4, #C13584, #E1306C, #FD1D1D, #F56040, #F77737, #FCAF45, #FFDC80);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .nav-menu {
            flex: 1;
        }

        .nav-item {
            display: flex;
            align-items: center;
            padding: 12px;
            margin-bottom: 8px;
            text-decoration: none;
            color: #262626;
            border-radius: 8px;
            transition: background-color 0.2s;
            font-size: 16px;
            font-weight: 500;
        }

        .nav-item:hover {
            background-color: #fafafa;
        }

        .nav-item.active {
            font-weight: 600;
            background-color: rgba(0, 149, 246, 0.05);
            color: #262626;
        }

        .nav-icon {
            font-size: 22px;
            width: 30px;
            margin-right: 16px;
        }

        .nav-text {
            font-size: 16px;
        }

        .notification-badge {
            background-color: #E1306C;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 600;
            margin-left: auto;
        }

        /* Profile Section */
        .profile-section {
            padding: 12px;
            margin-top: auto;
            border-top: 1px solid #dbdbdb;
        }

        .profile-info {
            display: flex;
            align-items: center;
            margin-bottom: 16px;
            cursor: pointer;
            padding: 8px;
            border-radius: 8px;
            transition: background-color 0.2s;
        }

        .profile-info:hover {
            background-color: #fafafa;
        }

        .profile-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            margin-right: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 14px;
            overflow: hidden;
            background: linear-gradient(45deg, #405DE6, #833AB4, #C13584, #E1306C, #FD1D1D);
        }

        .profile-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid white;
        }

        .profile-name {
            flex: 1;
            font-weight: 600;
            font-size: 14px;
        }

        .profile-email {
            font-size: 12px;
            color: #8e8e8e;
            margin-top: 2px;
        }

        /* Logout Button */
        .logout-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            background-color: #fafafa;
            color: #ed4956;
            border: 1px solid #dbdbdb;
            border-radius: 8px;
            padding: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .logout-btn:hover {
            background-color: #fff5f5;
            border-color: #ed4956;
        }

        .logout-btn i {
            margin-right: 8px;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 245px;
            padding: 30px 20px 60px;
            max-width: 935px;
            margin-right: auto;
        }

        /* Profile Header */
        .profile-header {
            background-color: #fff;
            border: 1px solid #dbdbdb;
            border-radius: 8px;
            padding: 40px;
            margin-bottom: 30px;
        }

        .profile-top {
            display: flex;
            align-items: center;
            gap: 30px;
            margin-bottom: 30px;
        }

        .profile-image {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            overflow: hidden;
            border: 4px solid transparent;
            background: linear-gradient(45deg, #405DE6, #833AB4, #C13584, #E1306C, #FD1D1D);
            padding: 4px;
        }

        .profile-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid white;
        }

        .profile-details {
            flex: 1;
        }

        .profile-username {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 20px;
        }

        .profile-username h1 {
            font-size: 28px;
            font-weight: 300;
            color: #262626;
        }

        .profile-actions {
            display: flex;
            gap: 10px;
        }

        .profile-btn {
            padding: 8px 24px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .profile-btn.primary {
            background-color: #0095f6;
            color: white;
            border: none;
        }

        .profile-btn.primary:hover {
            background-color: #0081d6;
        }

        .profile-btn.secondary {
            background-color: transparent;
            color: #262626;
            border: 1px solid #dbdbdb;
        }

        .profile-btn.secondary:hover {
            background-color: #fafafa;
        }

        .profile-stats {
            display: flex;
            gap: 40px;
            margin-bottom: 20px;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 20px;
            font-weight: 600;
            color: #262626;
            margin-bottom: 4px;
        }

        .stat-label {
            font-size: 14px;
            color: #8e8e8e;
        }

        .profile-bio {
            margin-top: 20px;
        }

        .profile-name-large {
            font-weight: 600;
            font-size: 16px;
            color: #262626;
            margin-bottom: 5px;
        }

        .profile-email-large {
            color: #8e8e8e;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .profile-bio-text {
            font-size: 14px;
            line-height: 1.5;
            color: #262626;
        }

        /* Edit Profile Form */
        .edit-form {
            margin-top: 30px;
            padding: 30px;
            background-color: #fff;
            border: 1px solid #dbdbdb;
            border-radius: 8px;
        }

        .edit-form h2 {
            font-size: 20px;
            font-weight: 600;
            color: #262626;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #dbdbdb;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #262626;
            margin-bottom: 8px;
        }

        .form-group input[type="text"],
        .form-group input[type="email"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #dbdbdb;
            border-radius: 8px;
            font-size: 14px;
            color: #262626;
            background-color: #fafafa;
        }

        .form-group input[type="text"]:focus,
        .form-group input[type="email"]:focus {
            outline: none;
            border-color: #0095f6;
            background-color: #fff;
        }

        .file-input-container {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
        }

        .file-input-container img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #dbdbdb;
        }

        .file-input-label {
            display: inline-block;
            padding: 10px 20px;
            background-color: #0095f6;
            color: white;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .file-input-label:hover {
            background-color: #0081d6;
        }

        .file-info {
            font-size: 12px;
            color: #8e8e8e;
            margin-top: 5px;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .submit-btn {
            padding: 12px 24px;
            background-color: #0095f6;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .submit-btn:hover {
            background-color: #0081d6;
        }

        .cancel-btn {
            padding: 12px 24px;
            background-color: transparent;
            color: #262626;
            border: 1px solid #dbdbdb;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .cancel-btn:hover {
            background-color: #fafafa;
        }

        /* Alerts */
        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert.success {
            background-color: rgba(56, 193, 114, 0.1);
            border: 1px solid #38c172;
            color: #155724;
        }

        .alert.error {
            background-color: rgba(231, 76, 60, 0.1);
            border: 1px solid #e74c3c;
            color: #721c24;
        }

        .alert i {
            font-size: 18px;
        }

        /* Posts Grid */
        .posts-section {
            margin-top: 30px;
        }

        .posts-section h2 {
            font-size: 20px;
            font-weight: 600;
            color: #262626;
            margin-bottom: 20px;
            padding-left: 10px;
        }

        .posts-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .post-item {
            position: relative;
            border-radius: 8px;
            overflow: hidden;
            cursor: pointer;
            aspect-ratio: 1/1;
            background-color: #fafafa;
        }

        .post-item:hover .post-overlay {
            opacity: 1;
        }

        .post-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .post-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 30px;
            opacity: 0;
            transition: opacity 0.2s;
        }

        .post-stat {
            display: flex;
            align-items: center;
            gap: 8px;
            color: white;
            font-weight: 600;
            font-size: 16px;
        }

        .post-stat i {
            font-size: 20px;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background-color: #fff;
            border: 1px solid #dbdbdb;
            border-radius: 8px;
            color: #8e8e8e;
        }

        .empty-icon {
            font-size: 60px;
            margin-bottom: 20px;
            color: #dbdbdb;
        }

        .empty-title {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #262626;
        }

        .empty-text {
            font-size: 14px;
            margin-bottom: 20px;
        }

        .upload-btn {
            display: inline-flex;
            align-items: center;
            padding: 10px 20px;
            background-color: #0095f6;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: background-color 0.2s;
        }

        .upload-btn:hover {
            background-color: #0081d6;
        }

        .upload-btn i {
            margin-right: 8px;
        }

        /* Mobile Top Bar */
        .top-bar {
            display: none;
            align-items: center;
            justify-content: space-between;
            padding: 12px 16px;
            background-color: #fff;
            border-bottom: 1px solid #dbdbdb;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .mobile-logo {
            font-size: 20px;
            font-weight: 700;
            color: #262626;
            background: linear-gradient(45deg, #405DE6, #5B51D8, #833AB4, #C13584, #E1306C, #FD1D1D, #F56040, #F77737, #FCAF45, #FFDC80);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .mobile-nav {
            display: flex;
            gap: 20px;
        }

        .mobile-nav a {
            color: #262626;
            font-size: 20px;
            position: relative;
        }

        .notification-badge-mobile {
            position: absolute;
            top: -6px;
            right: -8px;
            background-color: #E1306C;
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            font-weight: 600;
        }

        /* Responsive */
        @media (max-width: 1264px) {
            .sidebar {
                width: 72px;
            }

            .logo span,
            .nav-text,
            .profile-name,
            .profile-email,
            .logout-btn span,
            .notification-badge {
                display: none;
            }

            .logo {
                justify-content: center;
                padding: 12px 0;
            }

            .logo img {
                margin-right: 0;
            }

            .nav-icon {
                margin-right: 0;
                font-size: 24px;
            }

            .nav-item {
                justify-content: center;
                padding: 16px;
            }

            .profile-section {
                padding: 16px 0;
            }

            .profile-info {
                justify-content: center;
                flex-direction: column;
                text-align: center;
            }

            .profile-avatar {
                margin-right: 0;
                margin-bottom: 8px;
            }

            .main-content {
                margin-left: 72px;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                display: none;
            }

            .main-content {
                margin-left: 0;
                padding: 15px;
            }

            .top-bar {
                display: flex;
            }

            .profile-header {
                padding: 20px;
                border-radius: 0;
                border-left: none;
                border-right: none;
                margin-bottom: 15px;
                border-top: none;
            }

            .profile-top {
                flex-direction: column;
                text-align: center;
                gap: 20px;
            }

            .profile-image {
                width: 100px;
                height: 100px;
            }

            .profile-username {
                flex-direction: column;
                gap: 10px;
            }

            .profile-stats {
                justify-content: center;
                gap: 30px;
            }

            .edit-form {
                padding: 20px;
                border-radius: 0;
                border-left: none;
                border-right: none;
                margin-bottom: 15px;
                border-top: none;
            }

            .posts-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 10px;
            }

            .empty-state {
                border-radius: 0;
                border-left: none;
                border-right: none;
                margin-bottom: 15px;
                border-top: none;
            }
        }

        @media (max-width: 480px) {
            .posts-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Logo -->
        <a href="{{ route('dashboard') }}" class="logo">
            <img src="image/ok.png">
            <span>Larabum</span>
        </a>

        <!-- Navigation Menu -->
        <div class="nav-menu">
            <a href="{{ route('dashboard') }}" class="nav-item">
                <i class="fas fa-home nav-icon"></i>
                <span class="nav-text">Home</span>
            </a>

            <a href="#" class="nav-item">
                <i class="fas fa-search nav-icon"></i>
                <span class="nav-text">Search</span>
            </a>

            <a href="#" class="nav-item">
                <i class="fas fa-compass nav-icon"></i>
                <span class="nav-text">Explore</span>
            </a>

            <a href="#" class="nav-item">
                <i class="fas fa-envelope nav-icon"></i>
                <span class="nav-text">Messages</span>
            </a>

            @if(isset(auth()->user()->unreadNotificationsCount) && auth()->user()->unreadNotificationsCount > 0)
            <a href="{{ route('notifications') }}" class="nav-item">
                <i class="fas fa-heart nav-icon"></i>
                <span class="nav-text">Notifications</span>
                <span class="notification-badge">{{ auth()->user()->unreadNotificationsCount }}</span>
            </a>
            @else
            <a href="{{ route('notifications') }}" class="nav-item">
                <i class="fas fa-heart nav-icon"></i>
                <span class="nav-text">Notifications</span>
            </a>
            @endif

            <a href="{{ route('profile') }}" class="nav-item active">
                <i class="fas fa-user nav-icon"></i>
                <span class="nav-text">Profile</span>
            </a>
        </div>

        <!-- Profile Section -->
        <div class="profile-section">
            <div class="profile-info" onclick="window.location.href='{{ route('profile') }}'">
                <div class="profile-avatar">
                    @if(auth()->user()->avatar)
                        <img src="{{ asset('storage/'.auth()->user()->avatar) }}" alt="Profil User">
                    @else
                        {{ substr(auth()->user()->name, 0, 1) }}
                    @endif
                </div>
                <div>
                    <div class="profile-name">{{ auth()->user()->name }}</div>
                    <div class="profile-email">{{ auth()->user()->email }}</div>
                </div>
            </div>

            <!-- Logout Button -->
            <form action="/logout" method="GET" id="logoutForm">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Log Out</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Mobile Top Bar -->
    <div class="top-bar">
        <div class="mobile-logo">Larabum</div>
        <div class="mobile-nav">
            <a href="{{ route('dashboard') }}"><i class="fas fa-home"></i></a>
            <a href="#"><i class="fas fa-search"></i></a>
            @if(isset(auth()->user()->unreadNotificationsCount) && auth()->user()->unreadNotificationsCount > 0)
            <a href="{{ route('notifications') }}">
                <i class="fas fa-heart"></i>
                <span class="notification-badge-mobile">{{ auth()->user()->unreadNotificationsCount }}</span>
            </a>
            @else
            <a href="{{ route('notifications') }}"><i class="fas fa-heart"></i></a>
            @endif
            <a href="{{ route('profile') }}"><i class="fas fa-user"></i></a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Alert Messages -->
        @if(session('success'))
        <div class="alert success">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('success') }}</span>
        </div>
        @endif

        @if(session('error'))
        <div class="alert error">
            <i class="fas fa-exclamation-circle"></i>
            <span>{{ session('error') }}</span>
        </div>
        @endif

        @if($errors->any())
        <div class="alert error">
            <i class="fas fa-exclamation-circle"></i>
            <div>
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Profile Header -->
        <div class="profile-header">
            <div class="profile-top">
                <div class="profile-image">
                    <img src="{{ auth()->user()->avatar ? asset('storage/'.auth()->user()->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) . '&background=random&color=fff' }}"
                         alt="{{ auth()->user()->name }}"
                         id="profileImage">
                </div>

                <div class="profile-details">
                    <div class="profile-username">
                        <h1>{{ auth()->user()->name }}</h1>
                        <div class="profile-actions">
                            <a href="{{ route('dashboard') }}" class="profile-btn secondary">
                                <i class="fas fa-arrow-left"></i> Back
                            </a>
                        </div>
                    </div>

                    <div class="profile-stats">
                        <div class="stat-item">
                            <div class="stat-number">{{ $posts->where('user_id', auth()->id())->count() }}</div>
                            <div class="stat-label">posts</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">120</div>
                            <div class="stat-label">followers</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">75</div>
                            <div class="stat-label">following</div>
                        </div>
                    </div>

                    <div class="profile-bio">
                        <div class="profile-name-large">{{ auth()->user()->name }}</div>
                        <div class="profile-email-large">{{ auth()->user()->email }}</div>
                        <div class="profile-bio-text" style="color: #8e8e8e; font-style: italic;">Member since {{ auth()->user()->created_at->format('F Y') }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Profile Form -->
        <div class="edit-form">
            <h2>Edit Profile</h2>

            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" id="profileForm">
                @csrf

                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" name="name" id="name" value="{{ auth()->user()->name }}" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" value="{{ auth()->user()->email }}" required>
                </div>

                <div class="form-group">
                    <label>Profile Picture</label>
                    <div class="file-input-container">
                        <img src="{{ auth()->user()->avatar ? asset('storage/'.auth()->user()->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) . '&background=random&color=fff' }}"
                             id="avatarPreview">
                        <div>
                            <label for="avatarInput" class="file-input-label">
                                <i class="fas fa-camera"></i> Change Photo
                            </label>
                            <input type="file" name="avatar" id="avatarInput" accept="image/*" style="display: none;">
                            <div id="fileInfo" class="file-info">JPG, PNG, GIF up to 2MB</div>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="submit-btn" id="submitBtn">
                        <i class="fas fa-save"></i> Save Changes
                    </button>
                    <button type="button" class="cancel-btn" onclick="window.location.href='{{ route('profile') }}'">
                        Cancel
                    </button>
                </div>
            </form>
        </div>

        <!-- Posts Grid -->
        <div class="posts-section">
            <h2>My Posts</h2>

            @php
                $userPosts = $posts->where('user_id', auth()->id());
            @endphp

            @if($userPosts->count() > 0)
                <div class="posts-grid">
                    @foreach($userPosts as $post)
                    <div class="post-item">
                        <img src="{{ asset('storage/'.$post->image) }}" alt="Post image">
                        <div class="post-overlay">
                            <div class="post-stat">
                                <i class="fas fa-heart"></i>
                                <span>{{ $post->likes->count() ?? 0 }}</span>
                            </div>
                            <div class="post-stat">
                                <i class="fas fa-comment"></i>
                                <span>{{ $post->comments->count() ?? 0 }}</span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <!-- Empty State -->
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-camera"></i>
                    </div>
                    <div class="empty-title">No posts yet</div>
                    <div class="empty-text">Share your first photo to get started!</div>
                    <a href="{{ route('dashboard') }}" class="upload-btn">
                        <i class="fas fa-cloud-upload-alt"></i> Share Photo
                    </a>
                </div>
            @endif
        </div>
    </div>

    <script>
        // Logout confirmation
        document.getElementById('logoutForm').addEventListener('submit', function(e) {
            if (!confirm('Are you sure you want to logout?')) {
                e.preventDefault();
            }
        });

        // Mobile responsive behavior
        function checkScreenSize() {
            if (window.innerWidth <= 768) {
                document.querySelector('.sidebar').style.display = 'none';
                document.querySelector('.top-bar').style.display = 'flex';
            } else {
                document.querySelector('.sidebar').style.display = 'flex';
                document.querySelector('.top-bar').style.display = 'none';
            }
        }

        // Initial check
        checkScreenSize();

        // Check on resize
        window.addEventListener('resize', checkScreenSize);

        // Preview avatar image before upload
        document.getElementById('avatarInput').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.getElementById('avatarPreview');
            const fileInfo = document.getElementById('fileInfo');
            const profileImage = document.getElementById('profileImage');

            if (file) {
                // Validate file size (max 2MB)
                const maxSize = 2 * 1024 * 1024;
                if (file.size > maxSize) {
                    alert('File size too large! Maximum 2MB allowed.');
                    this.value = '';
                    return;
                }

                // Validate file type
                const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
                if (!validTypes.includes(file.type)) {
                    alert('Invalid file type! Please use JPG, PNG, or GIF.');
                    this.value = '';
                    return;
                }

                // Show preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    profileImage.src = e.target.result;
                }
                reader.readAsDataURL(file);

                // Update file info
                const fileName = file.name.length > 20 ? file.name.substring(0, 20) + '...' : file.name;
                fileInfo.textContent = `${fileName} (${(file.size/1024).toFixed(1)}KB)`;
                fileInfo.style.color = '#0095f6';
                fileInfo.style.fontWeight = '600';
            }
        });

        // Form validation
        document.getElementById('profileForm').addEventListener('submit', function(e) {
            const nameInput = document.getElementById('name');
            const emailInput = document.getElementById('email');
            const submitBtn = document.getElementById('submitBtn');

            // Validate name
            if (!nameInput.value.trim()) {
                e.preventDefault();
                alert('Name is required!');
                nameInput.style.borderColor = '#e74c3c';
                nameInput.focus();
                return;
            }

            // Validate email
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(emailInput.value.trim())) {
                e.preventDefault();
                alert('Please enter a valid email address!');
                emailInput.style.borderColor = '#e74c3c';
                emailInput.focus();
                return;
            }

            // Validate file if selected
            const fileInput = document.getElementById('avatarInput');
            if (fileInput.files.length > 0) {
                const file = fileInput.files[0];
                const maxSize = 2 * 1024 * 1024;

                if (file.size > maxSize) {
                    e.preventDefault();
                    alert('File size too large! Maximum 2MB allowed.');
                    return;
                }

                const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
                if (!validTypes.includes(file.type)) {
                    e.preventDefault();
                    alert('Invalid file type! Please use JPG, PNG, or GIF.');
                    return;
                }
            }

            // Show loading state
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Saving...';
            submitBtn.disabled = true;
        });

        // Auto-hide alerts after 5 seconds
        setTimeout(() => {
            document.querySelectorAll('.alert').forEach(alert => {
                alert.style.opacity = '0';
                alert.style.transition = 'opacity 0.5s ease';
                setTimeout(() => {
                    if (alert.parentNode) {
                        alert.remove();
                    }
                }, 500);
            });
        }, 5000);

        // Click on profile image to trigger file input
        document.getElementById('avatarPreview').addEventListener('click', function() {
            document.getElementById('avatarInput').click();
        });

        // Click on post items to view them (you can add your own logic)
        document.querySelectorAll('.post-item').forEach(item => {
            item.addEventListener('click', function() {
                // Here you can add logic to view the post
                alert('View post feature would be implemented here');
            });
        });
    </script>
</body>
</html>
