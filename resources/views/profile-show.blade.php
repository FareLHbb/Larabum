<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profil User</title>
<style>
:root {
    --primary: #4361ee;
    --primary-light: #4895ef;
    --primary-dark: #3a0ca3;
    --secondary: #7209b7;
    --danger: #ef476f;
    --success: #06d6a0;
    --warning: #ffd166;
    --dark: #1a202c;
    --light: #f8f9fa;
    --gray: #718096;
    --gray-light: #e2e8f0;
    --gray-dark: #4a5568;
    --shadow-sm: 0 2px 8px rgba(0,0,0,0.05);
    --shadow-md: 0 4px 20px rgba(0,0,0,0.08);
    --shadow-lg: 0 10px 40px rgba(0,0,0,0.12);
    --radius-sm: 8px;
    --radius-md: 12px;
    --radius-lg: 16px;
    --radius-xl: 20px;
    --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
}

*{
    box-sizing:border-box;
    margin:0;
    padding:0;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
}
body{
    background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
    min-height: 100vh;
}

/* HEADER */
.header{
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-bottom: 1px solid var(--gray-light);
    padding: 24px;
    text-align: center;
    font-size: 28px;
    font-weight: 600;
    color: var(--dark);
    box-shadow: var(--shadow-sm);
    position: sticky;
    top: 0;
    z-index: 100;
}

.header::before {
    content: '📸 ';
    font-family: 'Pacifico', cursive;
    background: linear-gradient(135deg, var(--primary), var(--secondary));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

/* CONTAINER */
.container{
    max-width: 1200px;
    margin: 40px auto;
    padding: 0 24px;
}

/* PROFILE CARD */
.profile-card{
    background: white;
    border-radius: var(--radius-xl);
    padding: 40px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-shadow: var(--shadow-lg);
    margin-bottom: 40px;
    border: 1px solid var(--gray-light);
    position: relative;
    overflow: hidden;
    transition: var(--transition);
}

.profile-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 6px;
    background: linear-gradient(90deg, var(--primary), var(--secondary));
}

.profile-card:hover{
    transform: translateY(-4px);
    box-shadow: var(--shadow-lg);
}

/* LEFT PROFILE */
.profile-left{
    display: flex;
    align-items: center;
    gap: 32px;
}

.profile-left img{
    width: 160px;
    height: 160px;
    border-radius: 50%;
    object-fit: cover;
    border: 5px solid white;
    box-shadow: var(--shadow-lg);
    transition: var(--transition);
}
.profile-left img:hover{
    transform: scale(1.05);
    box-shadow: var(--shadow-lg), 0 0 0 6px rgba(67, 97, 238, 0.1);
}

.profile-info h2{
    font-size: 32px;
    margin-bottom: 8px;
    color: var(--dark);
    font-weight: 700;
}
.profile-info p{
    color: var(--gray);
    font-size: 15px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.profile-info p i {
    color: var(--primary);
}

.stats{
    display: flex;
    gap: 32px;
    font-size: 15px;
}
.stats span{
    display: flex;
    flex-direction: column;
    align-items: center;
    min-width: 80px;
    padding: 12px 16px;
    background: linear-gradient(135deg, var(--light), white);
    border-radius: var(--radius-md);
    border: 1px solid var(--gray-light);
    transition: var(--transition);
}
.stats span:hover{
    transform: translateY(-4px);
    box-shadow: var(--shadow-md);
    border-color: var(--primary-light);
}
.stats span strong{
    color: var(--primary);
    font-size: 24px;
    font-weight: 700;
    margin-bottom: 4px;
}
.stats span span{
    font-size: 13px;
    color: var(--gray);
    background: none;
    border: none;
    padding: 0;
    min-width: auto;
}

/* FOLLOW BUTTON */
.follow-btn button{
    padding: 14px 40px;
    border: none;
    border-radius: 30px;
    font-weight: 600;
    font-size: 15px;
    cursor: pointer;
    transition: var(--transition);
    box-shadow: var(--shadow-md);
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 140px;
    justify-content: center;
}
.follow-btn button:hover{
    transform: translateY(-4px) scale(1.05);
    box-shadow: var(--shadow-lg);
}

.follow-btn button.following {
    background: var(--gray-light);
    color: var(--dark);
}

.follow-btn button.following:hover {
    background: var(--gray);
    color: white;
}

.follow-btn button.not-following {
    background: linear-gradient(135deg, var(--primary), var(--secondary));
    color: white;
}

.follow-btn button.not-following:hover {
    background: linear-gradient(135deg, var(--primary-dark), var(--secondary));
}

/* POSTS */
.posts{
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 24px;
}

.post-item{
    background: white;
    border-radius: var(--radius-lg);
    overflow: hidden;
    box-shadow: var(--shadow-md);
    transition: var(--transition);
    border: 1px solid var(--gray-light);
    position: relative;
}
.post-item:hover{
    transform: translateY(-8px);
    box-shadow: var(--shadow-lg);
}

.post-item img{
    width: 100%;
    height: 280px;
    object-fit: cover;
    transition: var(--transition);
}

.post-item:hover img {
    transform: scale(1.05);
}

.post-item::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(to top, rgba(0,0,0,0.3), transparent);
    opacity: 0;
    transition: var(--transition);
    pointer-events: none;
}

.post-item:hover::after {
    opacity: 1;
}

/* EMPTY */
.empty{
    text-align: center;
    color: var(--gray);
    font-size: 16px;
    margin-top: 60px;
    padding: 40px;
    background: white;
    border-radius: var(--radius-lg);
    border: 2px dashed var(--gray-light);
    grid-column: 1 / -1;
}

.empty:hover {
    border-color: var(--primary-light);
    background: var(--light);
}

/* FOOTER STATS LINKS */
.stats a{
    text-decoration: none;
    color: inherit;
}
.stats a:hover{
    color: var(--primary);
}

/* RESPONSIVE */
@media screen and (max-width: 768px) {
    .profile-card {
        flex-direction: column;
        gap: 30px;
        padding: 32px 24px;
        text-align: center;
    }

    .profile-left {
        flex-direction: column;
        text-align: center;
    }

    .profile-left img {
        width: 140px;
        height: 140px;
    }

    .profile-info h2 {
        font-size: 28px;
    }

    .stats {
        justify-content: center;
        flex-wrap: wrap;
        gap: 16px;
    }

    .stats span {
        min-width: 70px;
        padding: 10px 14px;
    }

    .stats span strong {
        font-size: 20px;
    }

    .follow-btn button {
        width: 100%;
        max-width: 200px;
    }

    .posts {
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
        gap: 20px;
    }
}

@media screen and (max-width: 480px) {
    .header {
        padding: 20px;
        font-size: 24px;
    }

    .container {
        padding: 0 16px;
    }

    .profile-card {
        padding: 24px 20px;
    }

    .profile-left img {
        width: 120px;
        height: 120px;
    }

    .profile-info h2 {
        font-size: 24px;
    }

    .posts {
        grid-template-columns: 1fr;
    }

    .post-item img {
        height: 240px;
    }
}

/* SCROLLBAR */
::-webkit-scrollbar {
    width: 8px;
}

::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 4px;
}

::-webkit-scrollbar-thumb {
    background: var(--primary);
    border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
    background: var(--primary-dark);
}

/* ANIMATIONS */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.profile-card {
    animation: fadeIn 0.6s ease-out;
}

.post-item {
    animation: fadeIn 0.5s ease-out;
}

.post-item:nth-child(1) { animation-delay: 0.1s; }
.post-item:nth-child(2) { animation-delay: 0.2s; }
.post-item:nth-child(3) { animation-delay: 0.3s; }
.post-item:nth-child(4) { animation-delay: 0.4s; }
.post-item:nth-child(5) { animation-delay: 0.5s; }
.post-item:nth-child(6) { animation-delay: 0.6s; }
.post-item:nth-child(7) { animation-delay: 0.7s; }
.post-item:nth-child(8) { animation-delay: 0.8s; }
</style>
<link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

<div class="header">Profil User</div>

<div class="container">

    @php
        // Cek apakah user sedang mengikuti profil ini
        $isFollowing = \App\Models\Follow::where('follower_id', auth()->id())
            ->where('following_id', $user->id)
            ->exists();
    @endphp

    <!-- PROFILE -->
    <div class="profile-card">
        <div class="profile-left">
            <img src="{{ $user->avatar ? asset('storage/'.$user->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=7209b7&color=fff&size=160' }}" alt="Avatar">
            <div class="profile-info">
                <h2>{{ $user->name }}</h2>
                <p><i class="fas fa-envelope"></i> {{ $user->email }}</p>

                <div class="stats">
                    <span>
                        <strong>{{ $posts->count() }}</strong>
                        <span>Posts</span>
                    </span>
                    <span>
                        <a href="{{ route('profile.followers', $user->id) }}">
                            <strong>{{ $user->followers()->count() }}</strong>
                            <span>Followers</span>
                        </a>
                    </span>
                    <span>
                        <a href="{{ route('profile.following', $user->id) }}">
                            <strong>{{ $user->following()->count() }}</strong>
                            <span>Following</span>
                        </a>
                    </span>
                </div>
            </div>
        </div>

        @if(auth()->id() !== $user->id)
        <div class="follow-btn">
            <form method="POST" action="{{ route('follow.toggle', $user->id) }}">
                @csrf
                <button class="{{ $isFollowing ? 'following' : 'not-following' }}">
                    <i class="fas fa-{{ $isFollowing ? 'user-minus' : 'user-plus' }}"></i>
                    {{ $isFollowing ? 'Unfollow' : 'Follow' }}
                </button>
            </form>
        </div>
        @endif
    </div>

    <!-- POSTS -->
    <div class="posts">
        @forelse($posts as $post)
            <div class="post-item">
                <a href="{{ route('post.show', ['post' => $post->id]) }}">
                    <img src="{{ asset('storage/'.$post->image) }}" alt="Post Image">
                </a>
            </div>
        @empty
            <div class="empty">
                <i class="fas fa-images" style="font-size: 40px; margin-bottom: 16px; color: var(--gray-light);"></i>
                <div style="font-size: 18px; color: var(--gray-dark); margin-bottom: 8px;">Belum ada postingan</div>
                <div style="font-size: 14px; color: var(--gray);">User ini belum membagikan momen apapun</div>
            </div>
        @endforelse
    </div>

</div>

</body>
</html>
