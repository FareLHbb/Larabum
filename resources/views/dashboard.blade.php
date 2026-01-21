<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Larabum • Instagram Style</title>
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

        .logo i {
            margin-right: 12px;
            color: #E1306C;
            font-size: 26px;
        }

        .logo img {
            width: 32px;
            height: 32px;
            margin-right: 12px;
            border-radius: 50px;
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
            max-width: 600px; /* Lebar tetap untuk posts */
            margin-right: auto;
        }

        /* Right Sidebar for Upload */
        .right-sidebar {
            width: 300px;
            background-color: #fff;
            border-left: 1px solid #dbdbdb;
            padding: 20px;
            position: fixed;
            right: 0;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            z-index: 99;
        }

        /* Upload Card */
        .upload-card {
            background-color: #fff;
            border: 1px solid #dbdbdb;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .upload-header {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #efefef;
        }

        .upload-header i {
            font-size: 24px;
            color: #0095f6;
            margin-right: 12px;
        }

        .upload-header h3 {
            font-size: 18px;
            font-weight: 600;
            color: #262626;
        }

        .file-upload-area {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 30px;
            border: 2px dashed #dbdbdb;
            border-radius: 8px;
            background-color: #fafafa;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 20px;
            text-align: center;
        }

        .file-upload-area:hover {
            border-color: #0095f6;
            background-color: #f0f8ff;
        }

        .file-upload-area i {
            font-size: 48px;
            color: #8e8e8e;
            margin-bottom: 15px;
        }

        .file-upload-area p {
            font-size: 16px;
            font-weight: 500;
            color: #262626;
            margin-bottom: 8px;
        }

        .file-upload-area span {
            font-size: 12px;
            color: #8e8e8e;
        }

        .file-input {
            display: none;
        }

        .file-preview {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
            min-height: 50px;
        }

        .preview-item {
            position: relative;
            width: 80px;
            height: 80px;
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #dbdbdb;
        }

        .preview-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .preview-badge {
            position: absolute;
            top: 5px;
            right: 5px;
            background: rgba(0, 0, 0, 0.7);
            color: white;
            font-size: 10px;
            padding: 2px 5px;
            border-radius: 3px;
            font-weight: bold;
        }

        .caption-input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #dbdbdb;
            border-radius: 8px;
            font-size: 14px;
            color: #262626;
            background-color: #fff;
            margin-bottom: 20px;
            resize: vertical;
            min-height: 100px;
        }

        .caption-input::placeholder {
            color: #8e8e8e;
        }

        .upload-btn {
            width: 100%;
            padding: 12px;
            background: linear-gradient(45deg, #405DE6, #833AB4, #E1306C);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .upload-btn:hover {
            opacity: 0.9;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 149, 246, 0.2);
        }

        .upload-btn i {
            font-size: 16px;
        }

        /* Photo Card */
        .photo-card {
            width: 100%;
            max-width: 600px;
            background-color: #fff;
            border: 1px solid #dbdbdb;
            border-radius: 8px;
            margin-bottom: 30px;
            overflow: hidden;
        }

        .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 16px;
        }

        .user-info {
            display: flex;
            align-items: center;
        }

        .user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            margin-right: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            overflow: hidden;
            background: linear-gradient(45deg, #405DE6, #833AB4, #C13584, #E1306C, #FD1D1D);
        }

        .user-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid white;
        }

        .username {
            font-weight: 600;
            font-size: 14px;
        }

        .post-time {
            color: #8e8e8e;
            font-size: 12px;
            margin-top: 2px;
        }

        .card-options {
            position: relative;
        }

        .options-btn {
            background: none;
            border: none;
            font-size: 18px;
            cursor: pointer;
            color: #262626;
        }

        .options-menu {
            display: none;
            position: absolute;
            right: 0;
            top: 100%;
            background-color: white;
            border: 1px solid #dbdbdb;
            border-radius: 4px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            z-index: 10;
            min-width: 150px;
        }

        .options-menu.show {
            display: block;
        }

        .option-item {
            display: block;
            width: 100%;
            padding: 12px 16px;
            text-align: left;
            background: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
            color: #262626;
            text-decoration: none;
        }

        .option-item:hover {
            background-color: #fafafa;
        }

        .option-item.delete {
            color: #ed4956;
        }

        .photo-image {
            width: 100%;
            max-height: 600px;
            display: block;
            object-fit: cover;
        }

        /* Card Actions */
        .card-actions {
            padding: 12px 16px 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .action-icons-left {
            display: flex;
            gap: 16px;
            align-items: center;
        }

        .action-icon {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #262626;
            transition: color 0.2s;
            padding: 4px;
        }

        .action-icon.liked {
            color: #ed4956 !important;
        }

        .action-icon.delete-btn {
            font-size: 18px;
            color: #8e8e8e;
        }

        .action-icon.delete-btn:hover {
            color: #e74c3c;
        }

        .likes-count {
            font-weight: 600;
            font-size: 14px;
            margin-left: 8px;
            color: #262626;
        }

        /* Card Content */
        .card-content {
            padding: 0 16px 16px;
        }

        .caption {
            margin-bottom: 8px;
            font-size: 14px;
            line-height: 1.5;
            color: #262626;
        }

        .caption-user {
            font-weight: 600;
            margin-right: 6px;
        }

        .view-comments {
            color: #8e8e8e;
            font-size: 14px;
            margin-bottom: 12px;
            cursor: pointer;
        }

        .timestamp {
            padding: 0 16px 16px;
            font-size: 12px;
            color: #8e8e8e;
            text-transform: uppercase;
        }

        /* Comments Section */
        .comments-section {
            border-top: 1px solid #dbdbdb;
            padding: 12px 16px 0;
        }

        .comment-item {
            display: flex;
            gap: 12px;
            margin-bottom: 12px;
        }

        .comment-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            flex-shrink: 0;
            overflow: hidden;
            background: linear-gradient(45deg, #405DE6, #833AB4, #C13584, #E1306C, #FD1D1D);
        }

        .comment-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid white;
        }

        .comment-content {
            flex: 1;
        }

        .comment-header {
            display: flex;
            align-items: center;
            margin-bottom: 4px;
        }

        .comment-username {
            font-weight: 600;
            color: #262626;
            font-size: 13px;
            margin-right: 8px;
        }

        .comment-text {
            font-size: 13px;
            color: #262626;
            line-height: 1.4;
        }

        .comment-actions {
            display: flex;
            gap: 12px;
            margin-top: 6px;
            font-size: 12px;
            color: #8e8e8e;
        }

        .comment-actions span {
            cursor: pointer;
        }

        .comment-actions span:hover {
            color: #262626;
        }

        .reply-item {
            margin-left: 40px;
            margin-top: 8px;
        }

        /* Forms */
        .reply-form, .comment-form, .edit-caption-form {
            display: flex;
            gap: 8px;
            margin-top: 12px;
        }

        .reply-form input, .comment-form input, .edit-caption-form input {
            flex: 1;
            padding: 10px 12px;
            border: 1px solid #dbdbdb;
            border-radius: 20px;
            font-size: 13px;
            color: #262626;
            background-color: #fafafa;
        }

        .reply-form button, .comment-form button, .edit-caption-form button {
            padding: 10px 16px;
            background-color: #0095f6;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .reply-form button:hover, .comment-form button:hover, .edit-caption-form button:hover {
            background-color: #0081d6;
        }

        .edit-caption-form {
            border-top: 1px solid #dbdbdb;
            padding-top: 16px;
            margin-top: 16px;
        }

        .comment-form button:disabled,
        .reply-form button:disabled {
            background-color: #b2dffc;
            cursor: not-allowed;
        }

        .sending {
            opacity: 0.7;
            position: relative;
        }

        .sending:after {
            content: "";
            position: absolute;
            width: 16px;
            height: 16px;
            top: 50%;
            left: 50%;
            margin-left: -8px;
            margin-top: -8px;
            border: 2px solid #ffffff;
            border-top-color: transparent;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Upload Button (Mobile) */
        .mobile-upload-btn {
            display: none;
            position: fixed;
            bottom: 20px;
            right: 20px;
            background-color: #0095f6;
            color: white;
            width: 56px;
            height: 56px;
            border-radius: 50%;
            border: none;
            font-size: 24px;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(0, 149, 246, 0.3);
            z-index: 90;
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

            .logo i {
                margin-right: 0;
                font-size: 28px;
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
                margin-right = 0;
                margin-bottom: 8px;
            }

            .main-content {
                margin-left: 72px;
                margin-right: 300px;
            }

            .right-sidebar {
                width: 300px;
            }
        }

        @media (max-width: 1024px) {
            .right-sidebar {
                display: none;
            }

            .main-content {
                margin-right: auto;
                max-width: 600px;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                display: none;
            }

            .main-content {
                margin-left: 0;
                padding: 15px;
                max-width: 100%;
                margin-right: 0;
            }

            .top-bar {
                display: flex;
            }

            .mobile-upload-btn {
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .upload-card, .photo-card {
                border-radius: 0;
                border-left: none;
                border-right: none;
                margin-bottom: 15px;
                border-top: none;
            }

            .photo-card {
                margin-bottom: 15px;
            }

            .right-sidebar {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Logo -->
        <a href="{{ route('dashboard') }}" class="logo">
            <img src="image/ok.png" style="width: 32px; height: 32px; margin-right: 12px;">
            <span>Larabum</span>
        </a>

        <!-- Navigation Menu -->
        <div class="nav-menu">
            <a href="{{ route('dashboard') }}" class="nav-item active">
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

            <a href="{{ route('profile') }}" class="nav-item">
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

    <!-- Right Sidebar (Upload Card) -->
    <div class="right-sidebar">
        <!-- Upload Card -->
        <div class="upload-card">
            <div class="upload-header">
                <i class="fas fa-cloud-upload-alt"></i>
                <h3>Share New Memory</h3>
            </div>

            <form method="POST" action="/post" enctype="multipart/form-data" class="upload-form" id="uploadForm">
                @csrf
                <label class="file-upload-area" for="fileInput">
                    <i class="fas fa-images"></i>
                    <p>Click to upload photos</p>
                    <span>Supported formats: JPG, PNG, GIF (max. 10MB)</span>
                    <input type="file" name="images[]" multiple required class="file-input" id="fileInput" accept="image/*">
                </label>

                <div id="filePreview" class="file-preview"></div>

                <textarea name="caption" placeholder="Write a caption for your photo..." class="caption-input" required></textarea>

                <button type="submit" class="upload-btn" id="uploadBtn">
                    <i class="fas fa-cloud-upload-alt"></i> Upload Now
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

    <!-- Main Content (Posts) -->
    <div class="main-content">
        <!-- Posts -->
        @if(isset($posts) && count($posts) > 0)
            @foreach($posts as $post)
            <div class="photo-card" id="post-{{ $post->id }}">
                <!-- Card Header -->
                <div class="card-header">
                    <div class="user-info">
                        <div class="user-avatar">
                            @if(isset($post->user->avatar))
                                <img src="{{ asset('storage/'.$post->user->avatar) }}" alt="{{ $post->user->name }}">
                            @else
                                {{ substr($post->user->name ?? 'U', 0, 1) }}
                            @endif
                        </div>
                        <div>
                            <div class="username">{{ $post->user->name ?? 'User' }}</div>
                            @if(isset($post->created_at))
                            <div class="post-time">{{ $post->created_at->diffForHumans() }}</div>
                            @endif
                        </div>
                    </div>

                    <!-- Options Menu -->
                    @if(isset($post->user_id) && auth()->check() && $post->user_id == auth()->id())
                    <div class="card-options">
                        <button class="options-btn" onclick="toggleOptions({{ $post->id }})">
                            <i class="fas fa-ellipsis-h"></i>
                        </button>
                        <div class="options-menu" id="options-menu-{{ $post->id }}">
                            <form method="POST" action="/post/{{ $post->id }}" style="display: inline;">
                                @csrf @method('DELETE')
                                <button type="submit" class="option-item delete" onclick="return confirm('Are you sure you want to delete this photo?')">
                                    <i class="fas fa-trash-alt" style="margin-right: 8px;"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Photo -->
                @if(isset($post->image))
                <img src="{{ asset('storage/'.$post->image) }}" class="photo-image">
                @endif

                <!-- Actions -->
                <div class="card-actions">
                    <div class="action-icons-left">
                        @if(auth()->check())
                        <form method="POST" action="/like/{{ $post->id }}" class="like-form" id="like-form-{{ $post->id }}">
                            @csrf
                            @php
                                $isLiked = false;
                                if(isset($post->likes) && method_exists($post->likes, 'contains')) {
                                    $isLiked = $post->likes->contains('user_id', auth()->id());
                                }
                            @endphp
                            <button type="submit" class="action-icon @if($isLiked) liked @endif" id="like-btn-{{ $post->id }}">
                                <i class="@if($isLiked) fas @else far @endif fa-heart"></i>
                            </button>
                        </form>
                        @endif

                        <div class="likes-count" id="likes-count-{{ $post->id }}">
                            @if(isset($post->likes) && method_exists($post->likes, 'count'))
                                {{ $post->likes->count() }} likes
                            @else
                                0 likes
                            @endif
                        </div>

                        <button class="action-icon" onclick="focusComment({{ $post->id }})">
                            <i class="far fa-comment"></i>
                        </button>
                        <button class="action-icon">
                            <i class="far fa-paper-plane"></i>
                        </button>
                        <button class="action-icon" style="margin-left: auto;">
                            <i class="far fa-bookmark"></i>
                        </button>
                    </div>

                    @if(isset($post->user_id) && auth()->check() && $post->user_id == auth()->id())
                    <form method="POST" action="/post/{{ $post->id }}" class="delete-form">
                        @csrf @method('DELETE')
                        <button type="submit" class="action-icon delete-btn" title="Delete post" onclick="return confirm('Are you sure you want to delete this photo?')">
                            <i class="far fa-trash-alt"></i>
                        </button>
                    </form>
                    @endif
                </div>

                <!-- Caption -->
                <div class="card-content">
                    <div class="caption">
                        <span class="caption-user">{{ $post->user->name ?? 'User' }}</span>
                        <span id="caption-text-{{ $post->id }}">{{ $post->caption ?? '' }}</span>
                    </div>

                    @if(isset($post->comments) && $post->comments->count() > 2)
                    <div class="view-comments" onclick="showAllComments({{ $post->id }})">View all {{ $post->comments->count() }} comments</div>
                    @endif

                    <!-- Comments Section -->
                    <div class="comments-section" id="comments-{{ $post->id }}">
                        @if(isset($post->comments) && $post->comments->count() > 0)
                            @foreach($post->comments->take(2) as $comment)
                            <div class="comment-item" id="comment-{{ $comment->id }}">
                                <div class="comment-avatar">
                                    @if(isset($comment->user->avatar))
                                        <img src="{{ asset('storage/'.$comment->user->avatar) }}" alt="{{ $comment->user->name }}">
                                    @else
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($comment->user->name ?? 'User') }}&background=random&color=fff" alt="Avatar">
                                    @endif
                                </div>
                                <div class="comment-content">
                                    <div class="comment-header">
                                        <span class="comment-username">{{ $comment->user->name ?? 'User' }}</span>
                                    </div>
                                    <div class="comment-text">{{ $comment->comment }}</div>
                                    <div class="comment-actions">
                                        <span>{{ $comment->created_at->diffForHumans() }}</span>
                                        <span onclick="showReplyForm({{ $comment->id }})">Reply</span>
                                        @if(auth()->check() && (isset($post->user_id) && $post->user_id == auth()->id()) || (isset($comment->user_id) && $comment->user_id == auth()->id()))
                                        <span onclick="deleteComment({{ $comment->id }})">Delete</span>
                                        @endif
                                    </div>

                                    <!-- Replies -->
                                    @if(isset($comment->replies) && $comment->replies->count() > 0)
                                        @foreach($comment->replies as $reply)
                                        <div class="reply-item comment-item" id="reply-{{ $reply->id }}">
                                            <div class="comment-avatar">
                                                @if(isset($reply->user->avatar))
                                                    <img src="{{ asset('storage/'.$reply->user->avatar) }}" alt="{{ $reply->user->name }}">
                                                @else
                                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($reply->user->name ?? 'User') }}&background=random&color=fff" alt="Avatar">
                                                @endif
                                            </div>
                                            <div class="comment-content">
                                                <div class="comment-header">
                                                    <span class="comment-username">{{ $reply->user->name ?? 'User' }}</span>
                                                </div>
                                                <div class="comment-text">{{ $reply->comment }}</div>
                                                <div class="comment-actions">
                                                    <span>{{ $reply->created_at->diffForHumans() }}</span>
                                                    @if(auth()->check() && (isset($post->user_id) && $post->user_id == auth()->id()) || (isset($reply->user_id) && $reply->user_id == auth()->id()))
                                                    <span onclick="deleteReply({{ $reply->id }})">Delete</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    @endif

                                    <!-- Reply Form (hidden by default) -->
                                    @if(auth()->check())
                                    <form class="reply-form" id="reply-form-{{ $comment->id }}" method="POST" action="/comment-reply/{{ $comment->id }}" style="display: none;">
                                        @csrf
                                        <input name="comment" placeholder="Add a reply..." required>
                                        <button type="submit" class="reply-submit-btn">Reply</button>
                                    </form>
                                    @endif
                                </div>
                            </div>
                            @endforeach
                        @endif
                    </div>

                    <!-- Add Comment Form -->
                    @if(auth()->check())
                    <form class="comment-form" method="POST" action="/comment/{{ $post->id }}" id="comment-form-{{ $post->id }}">
                        @csrf
                        <input name="comment" placeholder="Add a comment..." required>
                        <button type="submit" class="comment-submit-btn">Post</button>
                    </form>
                    @endif

                    <!-- Edit Caption -->
                    @if(isset($post->user_id) && auth()->check() && $post->user_id == auth()->id())
                    <form class="edit-caption-form" id="edit-caption-form-{{ $post->id }}" method="POST" action="/post/{{ $post->id }}" style="display: none;">
                        @csrf @method('PUT')
                        <input name="caption" placeholder="Edit caption" value="{{ $post->caption }}" required>
                        <button type="submit" class="caption-submit-btn">Update</button>
                    </form>
                    @endif
                </div>

                <!-- Timestamp -->
                @if(isset($post->created_at))
                <div class="timestamp">
                    {{ \Carbon\Carbon::parse($post->created_at)->format('M j') }}
                </div>
                @endif
            </div>
            @endforeach
        @else
        <!-- Empty State -->
        <div style="text-align: center; padding: 60px 20px; color: #8e8e8e; max-width: 500px; margin: 0 auto;">
            <div style="font-size: 60px; margin-bottom: 20px; color: #dbdbdb;">
                <i class="fas fa-camera"></i>
            </div>
            <div style="font-size: 18px; margin-bottom: 16px;">No posts yet</div>
            <p>Share your first photo to get started!</p>
        </div>
        @endif
    </div>

    <!-- Mobile Upload Button -->
    <a href="#" class="mobile-upload-btn" onclick="document.querySelector('.right-sidebar').scrollIntoView({behavior: 'smooth'}); return false;">
        <i class="fas fa-plus"></i>
    </a>

    <script>
        // Toggle options menu
        function toggleOptions(postId) {
            const menu = document.getElementById(`options-menu-${postId}`);
            const isVisible = menu.classList.contains('show');

            // Close all other menus
            document.querySelectorAll('.options-menu.show').forEach(otherMenu => {
                if (otherMenu !== menu) {
                    otherMenu.classList.remove('show');
                }
            });

            // Toggle current menu
            menu.classList.toggle('show');

            // Close menu when clicking outside
            if (!isVisible) {
                document.addEventListener('click', function closeMenu(e) {
                    if (!menu.contains(e.target) && !e.target.closest(`.options-btn`)) {
                        menu.classList.remove('show');
                        document.removeEventListener('click', closeMenu);
                    }
                });
            }
        }

        // Show all comments
        function showAllComments(postId) {
            const commentsSection = document.getElementById(`comments-${postId}`);
            const allComments = commentsSection.querySelectorAll('.comment-item');
            const viewCommentsBtn = commentsSection.previousElementSibling;

            allComments.forEach(comment => {
                comment.style.display = 'flex';
            });

            if (viewCommentsBtn) {
                viewCommentsBtn.style.display = 'none';
            }
        }

        // Show reply form
        function showReplyForm(commentId) {
            const replyForm = document.getElementById(`reply-form-${commentId}`);
            if (replyForm) {
                replyForm.style.display = 'flex';
                replyForm.querySelector('input').focus();
            }
        }

        // Focus comment input
        function focusComment(postId) {
            const card = document.getElementById(`post-${postId}`);
            const commentForm = card.querySelector('.comment-form');
            if (commentForm) {
                commentForm.querySelector('input').focus();
            }
        }

        // Like functionality with AJAX - DIKEMBALIKAN SEPERTI SEMULA
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.like-form').forEach(form => {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();

                    const postId = this.action.split('/').pop();
                    const likeBtn = document.getElementById(`like-btn-${postId}`);
                    const heartIcon = likeBtn.querySelector('i');
                    const likesCount = document.getElementById(`likes-count-${postId}`);

                    // Toggle UI immediately
                    const isLiked = heartIcon.classList.contains('fas');
                    const currentLikes = parseInt(likesCount.textContent) || 0;

                    if (isLiked) {
                        heartIcon.classList.remove('fas');
                        heartIcon.classList.add('far');
                        likeBtn.classList.remove('liked');
                        likesCount.textContent = `${Math.max(0, currentLikes - 1)} likes`;
                    } else {
                        heartIcon.classList.remove('far');
                        heartIcon.classList.add('fas');
                        likeBtn.classList.add('liked');
                        likesCount.textContent = `${currentLikes + 1} likes`;
                    }

                    // Send AJAX request
                    fetch(this.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: new URLSearchParams(new FormData(this))
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (!data.success) {
                            // Revert if failed
                            if (isLiked) {
                                heartIcon.classList.remove('far');
                                heartIcon.classList.add('fas');
                                likeBtn.classList.add('liked');
                                likesCount.textContent = `${currentLikes} likes`;
                            } else {
                                heartIcon.classList.remove('fas');
                                heartIcon.classList.add('far');
                                likeBtn.classList.remove('liked');
                                likesCount.textContent = `${currentLikes} likes`;
                            }
                        }

                        // Update count with server data if available
                        if (data.likes_count !== undefined) {
                            likesCount.textContent = `${data.likes_count} likes`;
                        }
                    })
                    .catch(error => {
                        console.error('Error liking post:', error);

                        // Revert on error
                        if (isLiked) {
                            heartIcon.classList.remove('far');
                            heartIcon.classList.add('fas');
                            likeBtn.classList.add('liked');
                            likesCount.textContent = `${currentLikes} likes`;
                        } else {
                            heartIcon.classList.remove('fas');
                            heartIcon.classList.add('far');
                            likeBtn.classList.remove('liked');
                            likesCount.textContent = `${currentLikes} likes`;
                        }

                        // Fallback: submit form normally
                        this.submit();
                    });
                });
            });
        });

        // FIXED: Upload form preview functionality
        document.addEventListener('DOMContentLoaded', function() {
            const fileInput = document.getElementById('fileInput');
            const filePreview = document.getElementById('filePreview');
            const uploadForm = document.getElementById('uploadForm');

            if (fileInput && filePreview) {
                fileInput.addEventListener('change', function() {
                    // Clear previous previews
                    filePreview.innerHTML = '';

                    if (this.files && this.files.length > 0) {
                        // Show preview container
                        filePreview.style.display = 'flex';

                        // Limit preview to 4 files max
                        const filesToProcess = Array.from(this.files).slice(0, 4);

                        filesToProcess.forEach((file, index) => {
                            if (file.type.startsWith('image/')) {
                                const reader = new FileReader();

                                reader.onload = function(e) {
                                    const previewItem = document.createElement('div');
                                    previewItem.className = 'preview-item';

                                    const img = document.createElement('img');
                                    img.src = e.target.result;
                                    img.alt = `Preview ${index + 1}`;

                                    const badge = document.createElement('div');
                                    badge.className = 'preview-badge';
                                    badge.textContent = `${index + 1}`;

                                    previewItem.appendChild(img);
                                    previewItem.appendChild(badge);
                                    filePreview.appendChild(previewItem);
                                };

                                reader.readAsDataURL(file);
                            }
                        });

                        // Show message if there are more than 4 files
                        if (this.files.length > 4) {
                            const extraFilesMsg = document.createElement('div');
                            extraFilesMsg.style.cssText = 'width: 100%; text-align: center; margin-top: 10px; font-size: 12px; color: #8e8e8e;';
                            extraFilesMsg.textContent = `+${this.files.length - 4} more file(s) selected`;
                            filePreview.appendChild(extraFilesMsg);
                        }
                    } else {
                        filePreview.style.display = 'none';
                    }
                });
            }

            // Form submission
            if (uploadForm) {
                const captionInput = uploadForm.querySelector('.caption-input');
                const uploadBtn = document.getElementById('uploadBtn');

                uploadForm.addEventListener('submit', function(e) {
                    e.preventDefault();

                    if (!fileInput.files.length) {
                        alert('Please select a photo first!');
                        return;
                    }

                    if (!captionInput.value.trim()) {
                        alert('Please write a caption for your photo!');
                        captionInput.focus();
                        return;
                    }

                    // Show loading state
                    const originalText = uploadBtn.innerHTML;
                    uploadBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sharing...';
                    uploadBtn.disabled = true;

                    // Submit the form
                    this.submit();
                });
            }
        });

        // Comment form with dynamic feedback
        document.querySelectorAll('.comment-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const commentInput = this.querySelector('input[name="comment"]');
                const submitBtn = this.querySelector('.comment-submit-btn');
                const postId = this.id.split('-')[2];

                if (!commentInput.value.trim()) {
                    alert('Please write a comment!');
                    return;
                }

                // Show loading state
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                submitBtn.disabled = true;

                // Send AJAX request
                fetch(this.action, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        comment: commentInput.value
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Reset form
                        commentInput.value = '';

                        // Add new comment dynamically
                        const commentsSection = document.getElementById(`comments-${postId}`);
                        const newComment = document.createElement('div');
                        newComment.className = 'comment-item';
                        newComment.innerHTML = `
                            <div class="comment-avatar">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=random&color=fff" alt="Avatar">
                            </div>
                            <div class="comment-content">
                                <div class="comment-header">
                                    <span class="comment-username">{{ auth()->user()->name }}</span>
                                </div>
                                <div class="comment-text">${data.comment.comment}</div>
                                <div class="comment-actions">
                                    <span>Just now</span>
                                    <span onclick="showReplyForm('new-${Date.now()}')">Reply</span>
                                    <span onclick="deleteComment('new-${Date.now()}')">Delete</span>
                                </div>
                            </div>
                        `;
                        commentsSection.appendChild(newComment);

                        // Update view all comments text if exists
                        const viewComments = commentsSection.previousElementSibling;
                        if (viewComments && viewComments.classList.contains('view-comments')) {
                            const countText = viewComments.textContent.match(/\d+/);
                            if (countText) {
                                const newCount = parseInt(countText[0]) + 1;
                                viewComments.textContent = `View all ${newCount} comments`;
                            }
                        }
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    // Fallback to form submission
                    this.submit();
                })
                .finally(() => {
                    // Restore button
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                });
            });
        });

        // Reply form with dynamic feedback
        document.querySelectorAll('.reply-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const replyInput = this.querySelector('input[name="comment"]');
                const submitBtn = this.querySelector('.reply-submit-btn');

                if (!replyInput.value.trim()) {
                    alert('Please write a reply!');
                    return;
                }

                // Show loading state
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                submitBtn.disabled = true;

                // Send form normally (no AJAX for simplicity)
                this.submit();
            });
        });

        // Edit caption form
        document.querySelectorAll('.edit-caption-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const captionInput = this.querySelector('input[name="caption"]');
                const submitBtn = this.querySelector('.caption-submit-btn');
                const postId = this.id.split('-')[3];

                if (!captionInput.value.trim()) {
                    alert('Please write a caption!');
                    return;
                }

                // Show loading state
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                submitBtn.disabled = true;

                // Send AJAX request
                fetch(this.action, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'X-HTTP-Method-Override': 'PUT'
                    },
                    body: JSON.stringify({
                        caption: captionInput.value,
                        _method: 'PUT'
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Update caption text
                        const captionText = document.getElementById(`caption-text-${postId}`);
                        captionText.textContent = captionInput.value;

                        // Hide edit form
                        this.style.display = 'none';

                        // Show success message
                        alert('Caption updated successfully!');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    // Fallback to form submission
                    this.submit();
                })
                .finally(() => {
                    // Restore button
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                });
            });
        });

        // Delete comment
        function deleteComment(commentId) {
            if (confirm('Are you sure you want to delete this comment?')) {
                const form = document.getElementById(`delete-comment-${commentId}`);
                if (form) {
                    form.submit();
                }
            }
        }

        // Delete reply
        function deleteReply(replyId) {
            if (confirm('Are you sure you want to delete this reply?')) {
                const form = document.getElementById(`delete-reply-${replyId}`);
                if (form) {
                    form.submit();
                }
            }
        }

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
                if (document.querySelector('.mobile-upload-btn')) {
                    document.querySelector('.mobile-upload-btn').style.display = 'flex';
                }
                if (document.querySelector('.right-sidebar')) {
                    document.querySelector('.right-sidebar').style.display = 'none';
                }
            } else {
                document.querySelector('.sidebar').style.display = 'flex';
                document.querySelector('.top-bar').style.display = 'none';
                if (document.querySelector('.mobile-upload-btn')) {
                    document.querySelector('.mobile-upload-btn').style.display = 'none';
                }
                if (document.querySelector('.right-sidebar')) {
                    document.querySelector('.right-sidebar').style.display = 'block';
                }
            }
        }

        // Initial check
        checkScreenSize();

        // Check on resize
        window.addEventListener('resize', checkScreenSize);
    </script>
</body>
</html>
