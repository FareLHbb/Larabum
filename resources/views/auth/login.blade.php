<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Larabum</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
            min-height: 100vh;
            display: flex;
        }

        .login-panel {
            flex: 0 0 40%;
            max-width: 500px;
            padding: 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background-color: #fff;
            position: relative;
            z-index: 2;
            box-shadow: 2px 0 10px rgba(0,0,0,0.05);
            overflow-y: auto;
            height: 100vh;
        }

        .login-content {
            max-width: 350px;
            width: 100%;
            margin: 0 auto;
        }

        .logo {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo-icon {
            font-size: 48px;
            color: #e4405f;
            margin-bottom: 10px;
        }

        /* ✅ FIX LOGO */
        .logo-icon img {
            width: 90px;
            height: auto;
            display: block;
            margin: 0 auto;
        }

        .logo-text {
            font-size: 32px;
            font-weight: 600;
            color: #262626;
            font-family: 'Brush Script MT', cursive;
        }

        .tagline {
            text-align: center;
            color: #8e8e8e;
            margin-bottom: 30px;
            font-size: 18px;
        }

        .login-card {
            background: #fff;
            border: 1px solid #dbdbdb;
            border-radius: 12px;
            padding: 30px;
            margin-bottom: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }

        .form-control {
            background-color: #fafafa;
            border: 1px solid #dbdbdb;
            border-radius: 8px;
            padding: 12px 16px;
            font-size: 14px;
            transition: all 0.3s;
            margin-bottom: 12px;
            width: 100%;
        }

        .form-control:focus {
            background-color: #fff;
            border-color: #0095f6;
            box-shadow: 0 0 0 2px rgba(0, 149, 246, 0.1);
            outline: none;
        }

        .btn-login {
            background-color: #0095f6;
            border: none;
            border-radius: 8px;
            padding: 12px;
            font-size: 14px;
            font-weight: 600;
            color: white;
            width: 100%;
            margin-top: 8px;
            transition: all 0.2s;
            cursor: pointer;
        }

        .btn-login:hover {
            background-color: #0081d6;
        }

        .btn-login:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        .divider {
            display: flex;
            align-items: center;
            margin: 20px 0;
            color: #8e8e8e;
            font-size: 13px;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #dbdbdb;
        }

        .divider span {
            padding: 0 15px;
        }

        .btn-facebook {
            background-color: transparent;
            border: 1px solid #dbdbdb;
            border-radius: 8px;
            padding: 12px;
            font-size: 14px;
            font-weight: 600;
            color: #385185;
            width: 100%;
            margin-bottom: 15px;
            transition: all 0.2s;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-facebook:hover {
            background-color: #fafafa;
        }

        .forgot-password {
            display: block;
            text-align: center;
            color: #00376b;
            text-decoration: none;
            font-size: 12px;
            margin-top: 15px;
            transition: color 0.2s;
        }

        .forgot-password:hover {
            color: #0095f6;
            text-decoration: underline;
        }

        .signup-card {
            background: #fff;
            border: 1px solid #dbdbdb;
            border-radius: 12px;
            padding: 25px;
            text-align: center;
            font-size: 14px;
            margin-top: 10px;
        }

        .signup-link {
            color: #0095f6;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s;
        }

        .signup-link:hover {
            color: #0081d6;
            text-decoration: underline;
        }

        /* Right Panel - Photo Grid */
        .photo-grid-panel {
            flex: 1;
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            position: relative;
            overflow: hidden;
        }

        .grid-title {
            color: white;
            text-align: center;
            margin-bottom: 30px;
            font-size: 24px;
            font-weight: 600;
            text-shadow: 0 2px 4px rgba(0,0,0,0.2);
        }

        .photo-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            grid-auto-rows: 200px;
            gap: 15px;
            padding: 20px;
            height: calc(100vh - 100px);
            overflow-y: auto;
        }

        .grid-item {
            position: relative;
            border-radius: 16px;
            overflow: hidden;
            cursor: pointer;
            transition: transform 0.3s, box-shadow 0.3s;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .grid-item:hover {
            transform: translateY(-5px) scale(1.02);
            box-shadow: 0 12px 30px rgba(0,0,0,0.3);
            z-index: 10;
        }

        .photo-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0) 50%);
            opacity: 0;
            transition: opacity 0.3s;
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
        }

        .grid-item:hover .photo-overlay {
            opacity: 1;
        }

        .photo-info {
            color: white;
            transform: translateY(20px);
            transition: transform 0.3s;
        }

        .grid-item:hover .photo-info {
            transform: translateY(0);
        }

        .photo-author {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }

        .author-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background-color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #333;
            font-weight: bold;
            font-size: 14px;
        }

        .author-name {
            font-size: 14px;
            font-weight: 600;
        }

        .photo-caption {
            font-size: 12px;
            line-height: 1.4;
            margin-bottom: 10px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .photo-stats {
            display: flex;
            gap: 15px;
            font-size: 11px;
            opacity: 0.9;
        }

        .photo-stat {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        /* Loading state */
        .photo-loading {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: loading 1.5s infinite;
        }

        @keyframes loading {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .photo-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 1024px) {
            body {
                flex-direction: column;
            }

            .login-panel {
                flex: 1;
                max-width: 100%;
                padding: 30px 20px;
                height: auto;
                overflow-y: visible;
                box-shadow: none;
                border-bottom: 1px solid #dbdbdb;
            }

            .photo-grid-panel {
                display: none;
            }
        }

        @media (max-width: 768px) {
            .login-content {
                max-width: 100%;
            }

            .login-card, .signup-card {
                padding: 20px;
            }
        }

        /* Scrollbar Styling */
        .photo-grid::-webkit-scrollbar {
            width: 6px;
        }

        .photo-grid::-webkit-scrollbar-track {
            background: rgba(255,255,255,0.1);
            border-radius: 3px;
        }

        .photo-grid::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.3);
            border-radius: 3px;
        }

        .photo-grid::-webkit-scrollbar-thumb:hover {
            background: rgba(255,255,255,0.5);
        }

        /* Alert Styling */
        .alert {
            border-radius: 8px;
            border: none;
            padding: 12px 16px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-danger {
            background-color: #fee;
            color: #c33;
            border-left: 4px solid #dc3545;
        }

        .alert-success {
            background-color: #efe;
            color: #393;
            border-left: 4px solid #28a745;
        }

        /* Photo grid item heights */
        .grid-item.tall {
            grid-row: span 2;
        }

        .grid-item.medium {
            height: 180px;
        }

        .grid-item.short {
            height: 150px;
        }

        /* Additional styles for scrollable login panel */
        .login-panel::-webkit-scrollbar {
            width: 6px;
        }

        .login-panel::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }

        .login-panel::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 3px;
        }

        .login-panel::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }

        /* Error styling */
        .invalid-feedback {
            display: block;
            color: #dc3545;
            font-size: 12px;
            margin-top: -8px;
            margin-bottom: 10px;
        }

        .form-control.is-invalid {
            border-color: #dc3545;
        }

        /* Image fallback styling */
        .image-fallback {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 14px;
            text-align: center;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="login-panel">
        <div class="login-content">
            <div class="logo">
                <div class="logo-icon">
                    <img src="{{ asset('image/logo.png') }}" alt="Larabum Logo" onerror="this.onerror=null; this.src='https://via.placeholder.com/90x90/667eea/ffffff?text=L'">
                </div>
                <div class="logo-text">Larabum</div>
            </div>

            <div class="tagline">
                Connect with friends and share your moments
            </div>

            <div class="login-card">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        @foreach ($errors->all() as $error)
                            <p class="mb-0">{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="/login" id="loginForm">
                    @csrf

                    <div class="mb-3">
                        <input type="text"
                               class="form-control @error('email') is-invalid @enderror"
                               id="email"
                               name="email"
                               placeholder="Email or Username"
                               value="{{ old('email') }}"
                               required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <input type="password"
                               class="form-control @error('password') is-invalid @enderror"
                               id="password"
                               name="password"
                               placeholder="Password"
                               required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn-login">
                        <span class="btn-text">Log In</span>
                        <span class="btn-loading" style="display: none;">
                            <i class="fas fa-spinner fa-spin"></i> Logging in...
                        </span>
                    </button>
                </form>

                <div class="divider">
                    <span>OR</span>
                </div>

                <button class="btn-facebook">
                    <i class="fab fa-facebook"></i>
                    Log in with Facebook
                </button>

                <a href="#" class="forgot-password">Forgot password?</a>
            </div>

            <div class="signup-card">
                <p class="mb-2">Don't have an account?</p>
                <a href="/register" class="signup-link">
                    <i class="fas fa-user-plus"></i> Sign up now
                </a>
            </div>
        </div>
    </div>

    <!-- Right Panel - Photo Grid -->
    <div class="photo-grid-panel">
        <h2 class="grid-title">Discover Amazing Moments</h2>
        <div class="photo-grid" id="photoGrid">
            <!-- Loading placeholders -->
            <div class="grid-item photo-loading tall"></div>
            <div class="grid-item photo-loading medium"></div>
            <div class="grid-item photo-loading short"></div>
            <div class="grid-item photo-loading medium"></div>
            <div class="grid-item photo-loading tall"></div>
            <div class="grid-item photo-loading short"></div>
        </div>
    </div>

    <script>
        // Fixed image URLs that don't require Unsplash API
        const localImages = [
            {
                id: 1,
                url: "https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=400&h=600&fit=crop",
                caption: "Fresh kicks for the weekend",
                author: "Shoe Collector",
                likes: "2.4k",
                comments: "128"
            },
            {
                id: 2,
                url: "https://images.unsplash.com/photo-1511556820780-d912e42b4980?w=400&h=600&fit=crop",
                caption: "Minimalist workspace setup",
                author: "Design Enthusiast",
                likes: "3.2k",
                comments: "245"
            },
            {
                id: 3,
                url: "https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=400&h=600&fit=crop",
                caption: "Healthy breakfast bowl",
                author: "Food Blogger",
                likes: "4.1k",
                comments: "312"
            },
            {
                id: 4,
                url: "https://images.unsplash.com/photo-1515378791036-0648a3ef77b2?w=400&h=600&fit=crop",
                caption: "Productive morning vibes",
                author: "Remote Worker",
                likes: "2.8k",
                comments: "189"
            },
            {
                id: 5,
                url: "https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=400&h=600&fit=crop",
                caption: "Golden hour portrait",
                author: "Photographer",
                likes: "5.6k",
                comments: "421"
            },
            {
                id: 6,
                url: "https://images.unsplash.com/photo-1512917774080-9991f1c4c750?w=400&h=600&fit=crop",
                caption: "Modern architecture",
                author: "Architecture Lover",
                likes: "3.9k",
                comments: "267"
            },
            {
                id: 7,
                url: "https://images.unsplash.com/photo-1506744038136-46273834b3fb?w=400&h=600&fit=crop",
                caption: "Mountain sunset view",
                author: "Nature Explorer",
                likes: "6.2k",
                comments: "512"
            },
            {
                id: 8,
                url: "https://images.unsplash.com/photo-1499951360447-b19be8fe80f5?w=400&h=600&fit=crop",
                caption: "Digital nomad essentials",
                author: "Tech Enthusiast",
                likes: "3.1k",
                comments: "198"
            },
            {
                id: 9,
                url: "https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=400&h=600&fit=crop",
                caption: "Abstract art piece",
                author: "Art Collector",
                likes: "2.7k",
                comments: "156"
            }
        ];

        // Generate photo grid with real images
        function generatePhotoGrid() {
            const grid = document.getElementById('photoGrid');
            grid.innerHTML = ''; // Clear loading placeholders

            const heightClasses = ['tall', 'medium', 'short'];

            localImages.forEach((photo, index) => {
                const gridItem = document.createElement('div');
                const heightClass = heightClasses[index % 3];
                gridItem.className = `grid-item ${heightClass}`;

                // Create image element for better error handling
                const img = new Image();
                img.src = photo.url;

                // Handle image load
                img.onload = function() {
                    gridItem.style.backgroundImage = `url('${photo.url}')`;
                    gridItem.classList.add('loaded');
                };

                // Handle image error
                img.onerror = function() {
                    // Use fallback gradient or placeholder
                    gridItem.classList.add('image-fallback');
                    gridItem.innerHTML = `
                        <div style="text-align: center; padding: 20px;">
                            <i class="fas fa-image fa-2x"></i>
                            <p style="margin-top: 10px;">${photo.caption}</p>
                        </div>
                    `;
                };

                // Create overlay with info
                const overlay = document.createElement('div');
                overlay.className = 'photo-overlay';

                const photoInfo = document.createElement('div');
                photoInfo.className = 'photo-info';

                // Author info
                const authorDiv = document.createElement('div');
                authorDiv.className = 'photo-author';

                const avatar = document.createElement('div');
                avatar.className = 'author-avatar';
                avatar.textContent = photo.author.charAt(0);

                const authorName = document.createElement('div');
                authorName.className = 'author-name';
                authorName.textContent = photo.author;

                authorDiv.appendChild(avatar);
                authorDiv.appendChild(authorName);

                // Caption
                const caption = document.createElement('div');
                caption.className = 'photo-caption';
                caption.textContent = photo.caption;

                // Stats
                const stats = document.createElement('div');
                stats.className = 'photo-stats';
                stats.innerHTML = `
                    <div class="photo-stat">
                        <i class="fas fa-heart"></i> ${photo.likes}
                    </div>
                    <div class="photo-stat">
                        <i class="fas fa-comment"></i> ${photo.comments}
                    </div>
                `;

                photoInfo.appendChild(authorDiv);
                photoInfo.appendChild(caption);
                photoInfo.appendChild(stats);
                overlay.appendChild(photoInfo);
                gridItem.appendChild(overlay);

                // Add click event to simulate navigation
                gridItem.addEventListener('click', function() {
                    alert('Viewing: ' + photo.caption + ' by ' + photo.author);
                });

                grid.appendChild(gridItem);

                // Add staggered animation
                setTimeout(() => {
                    gridItem.style.opacity = '0';
                    gridItem.style.transform = 'translateY(20px)';

                    setTimeout(() => {
                        gridItem.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                        gridItem.style.opacity = '1';
                        gridItem.style.transform = 'translateY(0)';
                    }, index * 100);
                }, 0);
            });
        }

        // Form validation and submission
        document.addEventListener('DOMContentLoaded', function() {
            const loginForm = document.getElementById('loginForm');

            if (loginForm) {
                loginForm.addEventListener('submit', function(e) {
                    const email = document.getElementById('email').value;
                    const password = document.getElementById('password').value;
                    const btnText = document.querySelector('.btn-text');
                    const btnLoading = document.querySelector('.btn-loading');
                    const submitBtn = this.querySelector('.btn-login');

                    if (!email || !password) {
                        e.preventDefault();

                        // Show error animation
                        const inputs = document.querySelectorAll('.form-control');
                        inputs.forEach(input => {
                            if (!input.value) {
                                input.style.borderColor = '#dc3545';
                                input.style.boxShadow = '0 0 0 2px rgba(220, 53, 69, 0.1)';

                                setTimeout(() => {
                                    input.style.borderColor = '#dbdbdb';
                                    input.style.boxShadow = 'none';
                                }, 1500);
                            }
                        });

                        return false;
                    }

                    // Add loading state
                    submitBtn.disabled = true;
                    if (btnText) btnText.style.display = 'none';
                    if (btnLoading) btnLoading.style.display = 'inline-block';

                    return true;
                });
            }

            // Initialize photo grid with delay for loading effect
            setTimeout(() => {
                generatePhotoGrid();
            }, 800);

            // Handle logo image error
            const logoImg = document.querySelector('.logo-icon img');
            if (logoImg) {
                logoImg.onerror = function() {
                    this.src = 'https://via.placeholder.com/90x90/667eea/ffffff?text=L';
                    this.style.borderRadius = '50%';
                    this.style.padding = '10px';
                };
            }

            // Add smooth scroll behavior for small screens
            if (window.innerHeight < 700) {
                setTimeout(() => {
                    const signupCard = document.querySelector('.signup-card');
                    if (signupCard) {
                        signupCard.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                    }
                }, 1000);
            }
        });

        // Infinite scroll simulation
        let currentPage = 1;
        let isLoading = false;
        const photoGrid = document.getElementById('photoGrid');

        if (photoGrid) {
            photoGrid.addEventListener('scroll', function() {
                if (this.scrollTop + this.clientHeight >= this.scrollHeight - 100 && !isLoading) {
                    if (currentPage < 2) { // Simulate 2 pages of content
                        currentPage++;
                        loadMorePhotos();
                    }
                }
            });
        }

        function loadMorePhotos() {
            isLoading = true;

            // Show loading indicator
            const loadingItem = document.createElement('div');
            loadingItem.className = 'grid-item photo-loading tall';
            if (photoGrid) photoGrid.appendChild(loadingItem);

            // Simulate API delay
            setTimeout(() => {
                if (loadingItem.parentNode) {
                    loadingItem.remove();
                }

                // Add more images from the same list
                localImages.forEach((photo, index) => {
                    const gridItem = document.createElement('div');
                    const heightClass = ['tall', 'medium', 'short'][(localImages.length + index) % 3];
                    gridItem.className = `grid-item ${heightClass}`;

                    const img = new Image();
                    img.src = photo.url;

                    img.onload = function() {
                        gridItem.style.backgroundImage = `url('${photo.url}')`;
                    };

                    img.onerror = function() {
                        gridItem.classList.add('image-fallback');
                        gridItem.innerHTML = `<div style="text-align: center; padding: 20px;">
                            <i class="fas fa-image fa-2x"></i>
                            <p style="margin-top: 10px;">${photo.caption}</p>
                        </div>`;
                    };

                    const overlay = document.createElement('div');
                    overlay.className = 'photo-overlay';

                    gridItem.appendChild(overlay);
                    if (photoGrid) photoGrid.appendChild(gridItem);

                    // Add click event
                    gridItem.addEventListener('click', function() {
                        alert('Viewing: ' + photo.caption + ' by ' + photo.author);
                    });

                    // Animate in
                    setTimeout(() => {
                        gridItem.style.opacity = '0';
                        gridItem.style.transform = 'translateY(20px)';

                        setTimeout(() => {
                            gridItem.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                            gridItem.style.opacity = '1';
                            gridItem.style.transform = 'translateY(0)';
                        }, 50);
                    }, index * 50);
                });

                isLoading = false;
            }, 1000);
        }
    </script>
</body>
</html>
