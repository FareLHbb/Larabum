<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications • Larabum</title>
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

        /* Notifications Header */
        .notifications-header {
            background-color: #fff;
            border: 1px solid #dbdbdb;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .notifications-header h1 {
            font-size: 24px;
            font-weight: 600;
            color: #262626;
            margin-bottom: 5px;
        }

        .notifications-header p {
            color: #8e8e8e;
            font-size: 14px;
        }

        /* Notification Card */
        .notification-card {
            background-color: #fff;
            border: 1px solid #dbdbdb;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 16px;
            transition: all 0.2s;
            cursor: pointer;
        }

        .notification-card:hover {
            background-color: #fafafa;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .notification-icon {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .notification-icon.like {
            background: linear-gradient(45deg, #ff3040, #ff6b6b);
            color: white;
        }

        .notification-icon.comment {
            background: linear-gradient(45deg, #405DE6, #5851db);
            color: white;
        }

        .notification-icon.follow {
            background: linear-gradient(45deg, #833AB4, #C13584);
            color: white;
        }

        .notification-icon.default {
            background: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888);
            color: white;
        }

        .notification-content {
            flex: 1;
        }

        .notification-message {
            font-size: 14px;
            line-height: 1.5;
            color: #262626;
            margin-bottom: 4px;
        }

        .notification-message a {
            color: #00376b;
            text-decoration: none;
            font-weight: 600;
        }

        .notification-message a:hover {
            text-decoration: underline;
        }

        .notification-time {
            font-size: 12px;
            color: #8e8e8e;
        }

        .notification-read {
            opacity: 0.7;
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

        .back-btn {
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

        .back-btn:hover {
            background-color: #0081d6;
        }

        .back-btn i {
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

            .notifications-header,
            .notification-card,
            .empty-state {
                border-radius: 0;
                border-left: none;
                border-right: none;
                margin-bottom: 15px;
                border-top: none;
            }

            .notification-card {
                padding: 16px;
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

            <a href="{{ route('notifications') }}" class="nav-item active">
                <i class="fas fa-heart nav-icon"></i>
                <span class="nav-text">Notifications</span>
                @if(count($notifications ?? []) > 0)
                <span class="notification-badge">{{ count($notifications) }}</span>
                @endif
            </a>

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

    <!-- Mobile Top Bar -->
    <div class="top-bar">
        <div class="mobile-logo">Larabum</div>
        <div class="mobile-nav">
            <a href="{{ route('dashboard') }}"><i class="fas fa-home"></i></a>
            <a href="#"><i class="fas fa-search"></i></a>
            <a href="{{ route('notifications') }}">
                <i class="fas fa-heart"></i>
                @if(count($notifications ?? []) > 0)
                <span class="notification-badge-mobile">{{ count($notifications) }}</span>
                @endif
            </a>
            <a href="{{ route('profile') }}"><i class="fas fa-user"></i></a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Notifications Header -->
        <div class="notifications-header">
            <h1>Notifications</h1>
            <p>Your recent activities and updates</p>
        </div>

        <!-- Notifications List -->
        @if(count($notifications ?? []) == 0)
            <!-- Empty State -->
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="far fa-bell"></i>
                </div>
                <div class="empty-title">No notifications yet</div>
                <div class="empty-text">When you get notifications, they'll appear here</div>
                <a href="{{ route('dashboard') }}" class="back-btn">
                    <i class="fas fa-home"></i> Back to Home
                </a>
            </div>
        @else
            @foreach($notifications as $note)
                @php
                    // Determine icon based on notification type
                    $icon = 'default';
                    $message = $note->data['message'] ?? 'New notification';

                    if (strpos(strtolower($message), 'like') !== false) {
                        $icon = 'like';
                    } elseif (strpos(strtolower($message), 'comment') !== false) {
                        $icon = 'comment';
                    } elseif (strpos(strtolower($message), 'follow') !== false) {
                        $icon = 'follow';
                    }

                    // Check if notification is read
                    $isRead = isset($note->read_at);
                @endphp

                <div class="notification-card @if($isRead) notification-read @endif">
                    <div class="notification-icon {{ $icon }}">
                        @if($icon == 'like')
                            <i class="fas fa-heart"></i>
                        @elseif($icon == 'comment')
                            <i class="fas fa-comment"></i>
                        @elseif($icon == 'follow')
                            <i class="fas fa-user-plus"></i>
                        @else
                            <i class="fas fa-bell"></i>
                        @endif
                    </div>

                    <div class="notification-content">
                        <div class="notification-message">
                            {!! nl2br(e($message)) !!}
                        </div>
                        <div class="notification-time">
                            {{ $note->created_at->diffForHumans() }}
                        </div>
                    </div>
                </div>
            @endforeach
        @endif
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

        // Notification click handler
        document.querySelectorAll('.notification-card').forEach(card => {
            card.addEventListener('click', function() {
                // You can add logic here to mark notification as read
                // or navigate to the relevant content
                this.classList.add('notification-read');
            });
        });
    </script>
</body>
</html>
