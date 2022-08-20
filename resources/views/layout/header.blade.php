<header class="site-header">
    <div class="container">
        <a href="index.html" class="branding">
            <img src="images/logo.jpg" alt="images" class="logo">
            <h1 class="site-title" style="font-weight: 700;">ONA IWA MIMO CHERUBIM AND SERAPHIM CHURCH OF NIGERIA AND OVERSEAS</h1>
        </a>

        <div class="main-navigation">
            <button class="menu-toggle"><i class="fa fa-bars"></i> Menu</button>
            <ul class="menu">
                <li class="menu-item current-menu-item"><a href="{{ route('welcome') }}">Home</a></li>
                <li class="menu-item"><a href="{{ route('sermon') }}">Sermons</a></li>
                <li class="menu-item"><a href="{{ route('event') }}">Events</a></li>
                <li class="menu-item"><a href="{{ route('welcome') }}"><img src="{{ Voyager::Image(setting('site.logo')) }}" alt="{{ setting('site.title') }}" class="logo"></a></li>
                <li class="menu-item"><a href="{{ route('about') }}">About Us</a></li>
                <li class="menu-item"><a href="{{ route('blog') }}">Blogs</a></li>
                <!-- <li class="menu-item"><a href="register.html">Registration</a></li> -->
                <li class="menu-item"><a href="{{ route('contact-us') }}">Contact</a></li>
            </ul>
        </div>

        <div class="mobile-navigation"></div>
    </div>
</header>
