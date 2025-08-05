
<nav class="navbar navbar-expand-lg main_menu" id="main_menu_area">
    <div class="container">
        <!-- Logo on the left -->
        <a class="navbar-brand" href="{{url('/')}}">
            <img src="{{asset($generalSetting->logo)}}" alt="Logo" class="navbar-logo">
        </a>
        
        <!-- Mobile toggle button -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <i class="far fa-bars"></i>
        </button>
        
        <!-- Centered menu -->
        <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="{{Route::currentRouteName() == 'home' ? '#home-page' : url('/')}}">Home</a>
                </li>
                @if (Route::currentRouteName() == 'home')
                    <li class="nav-item">
                        <a class="nav-link" href="#about-page">About</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#skills-page">Skills</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#contact-page">Contact</a>
                    </li>
                @endif

                <li class="nav-item">
                    <a class="nav-link" href="{{route('blog')}}">Blogs</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<style>
.navbar {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    padding: 15px 0;
}

.navbar-brand {
    display: flex;
    align-items: center;
}

.navbar-logo {
    max-height: 50px;
    width: auto;
    transition: transform 0.3s ease;
}

.navbar-logo:hover {
    transform: scale(1.05);
}

.navbar-nav {
    gap: 20px;
}

.nav-link {
    color: #ffffff !important;
    font-weight: 500;
    font-size: 16px;
    padding: 10px 15px !important;
    border-radius: 25px;
    transition: all 0.3s ease;
    position: relative;
}

.nav-link:hover {
    color: #ffffff !important;
    background-color: rgba(255,255,255,0.1);
    transform: translateY(-2px);
}

.nav-link.active {
    background-color: rgba(255,255,255,0.2);
    color: #ffffff !important;
}

.navbar-toggler {
    border: none;
    color: #ffffff;
}

.navbar-toggler:focus {
    box-shadow: none;
}

.navbar-toggler i {
    font-size: 24px;
}

/* Responsive adjustments */
@media (max-width: 991.98px) {
    .navbar-collapse {
        margin-top: 15px;
    }
    
    .navbar-nav {
        text-align: center;
        gap: 10px;
    }
    
    .nav-link {
        padding: 12px 20px !important;
    }
}
</style>
