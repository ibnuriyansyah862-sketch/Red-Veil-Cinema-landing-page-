<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="{{ asset('css/welcome.css')}}">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@600&family=Syne:wght@800&display=swap" rel="stylesheet">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RED VEIL CINEMA</title>
</head>
<body>

    <div class="ambient ambient-red"></div>
    <div class="ambient ambient-orange"></div>
    <div class="ambient ambient-teal"></div>

    <div class="page-wrapper">

        <header class="navbar">

            <div class="logo-box">
                <img src="{{ asset('logo red veil.png')}}" alt="">
            </div>

            <h1>RED VEIL CINEMA</h1>

            
            <div class="nav-btns">
                @guest
                <a href="{{ route('login')}}">Login</a>
                <a href="{{ route('register')}}" class="register">Register</a> 
                @endguest

                @auth
                <form method="post" action="{{ route('logout')}}">
                @csrf
                <button type="submit" class="nav-logout">Logout</button> 
            </form>
            <div class="welcome-area">
                <div class="welcome-user"> Hallo, {{Auth::user()->name}}</div>
            </div>
                @endauth
            </div>   
            </div>
        </header>

        <section class="hero">

            <div class="hero-content">

                <p class="tagline">
                    Feel the moments beyond
                </p>

                <div class="search-box">
                    <input type="text" placeholder="Search movie...">
                </div>

            </div>

        </section>

        <section class="promo-section">

            <div class="promo-card">
                <img src="{{ asset('makan.png')}}">
            </div>

            <div class="promo-card">
                <img src="{{ asset('minum.png')}}">
            </div>

            <div class="promo-card">
                <img src="{{ asset('paket.png')}}">
            </div>

        </section>

        <section class="movie-section">

            <div class="section-title">
                <h2>OUR MOST POPULAR MOVIE</h2>
                <button>See All</button>
            </div>

            <div class="movie-carousel-container">
                <button class="slide-btn prev-btn" onclick="slideContainer(this, 'left')">&#10094;</button>
                
                <div class="movie-grid">
                    <div class="movie-card"><img src="{{ asset('poster/the silencs.jpg')}}"></div>
                    <div class="movie-card"><img src="{{ asset('poster/malboro.jpg')}}"></div>
                    <div class="movie-card"><img src="{{ asset('poster/smile.jpg')}}"></div>
                    <div class="movie-card"><img src="{{ asset('poster/13th.jpg')}}"></div>
                    <div class="movie-card"><img src="{{ asset('poster/beam.jpg')}}"></div>
                    <div class="movie-card"><img src="{{ asset('poster/asa.jpg')}}"></div>
                    <div class="movie-card"><img src="{{ asset('poster/ghost.jpg')}}"></div>
                    <div class="movie-card"><img src="{{ asset('poster/power.jpg')}}"></div>
                    <div class="movie-card"><img src="{{ asset('poster/the silencs.jpg')}}"></div>
                    <div class="movie-card"><img src="{{ asset('poster/malboro.jpg')}}"></div>
                    <div class="movie-card"><img src="{{ asset('poster/smile.jpg')}}"></div>
                    <div class="movie-card"><img src="{{ asset('poster/13th.jpg')}}"></div>
                    <div class="movie-card"><img src="{{ asset('poster/beam.jpg')}}"></div>
                    <div class="movie-card"><img src="{{ asset('poster/asa.jpg')}}"></div>
                    <div class="movie-card"><img src="{{ asset('poster/ghost.jpg')}}"></div>
                    <div class="movie-card"><img src="{{ asset('poster/power.jpg')}}"></div>
                </div>
                
                <button class="slide-btn next-btn" onclick="slideContainer(this, 'right')">&#10095;</button>
            </div>

        </section>

        <section class="movie-section">

            <div class="section-title">
                <h2>ADVENCE TICKET</h2>
                <button>See All</button>
            </div>

            <div class="movie-carousel-container">
                <button class="slide-btn prev-btn" onclick="slideContainer(this, 'left')">&#10094;</button>
                
                <div class="movie-grid">
                    <div class="movie-card"><img src="{{ asset('poster/13th.jpg')}}"></div>
                    <div class="movie-card"><img src="{{ asset('poster/beam.jpg')}}"></div>
                    <div class="movie-card"><img src="{{ asset('poster/power.jpg')}}"></div>
                    <div class="movie-card"><img src="{{ asset('poster/asa.jpg')}}"></div>
                    <div class="movie-card"><img src="{{ asset('poster/the trick.jpg')}}"></div>
                    <div class="movie-card"><img src="{{ asset('poster/smile.jpg')}}"></div>
                    <div class="movie-card"><img src="{{ asset('poster/the silencs.jpg')}}"></div>
                    <div class="movie-card"><img src="{{ asset('poster/malboro.jpg')}}"></div>
                    <div class="movie-card"><img src="{{ asset('poster/smile.jpg')}}"></div>
                    <div class="movie-card"><img src="{{ asset('poster/the silencs.jpg')}}"></div>
                    <div class="movie-card"><img src="{{ asset('poster/smile.jpg')}}"></div>
                </div>

                <button class="slide-btn next-btn" onclick="slideContainer(this, 'right')">&#10095;</button>
            </div>

        </section>

    </div>

    <script>
        function slideContainer(buttonElement, direction) {
            // Mengambil elemen .movie-grid terdekat di dalam container yang sama
            const grid = buttonElement.parentElement.querySelector('.movie-grid');
            
            // Lebar geser: 200px (lebar card) + 30px (gap antar poster) = 230px
            const scrollDistance = 230; 
            
            if (direction === 'left') {
                grid.scrollLeft -= scrollDistance;
            } else {
                grid.scrollLeft += scrollDistance;
            }
        }
    </script>

</body>
</html>