@extends('layout.app')
@section('title', 'Welcome')
@section('mtitle', setting('site.title'))
@section('mdescription', setting('site.description'))
@section('mimage', Voyager::Image(setting('site.logo')))

@section('content')
<!-- hero start -->
<div class="hero">
    <div class="slides">
        <li data-bg-image="images/home-bg.jpg">
            <div class="container">
                <div class="slide-content">
                    <small class="slide-subtitle">ONA IWA MIMO CHERUBIM AND SERAPHIM CHURCH OF NIGERIA AND OVERSEAS</small>
                    <h2 class="slide-title">And an highway shall be there...</h2>

                    <a href="history.html" class="bg-brown button cl-white fs-16">Read More</a>
                </div>
            </div>
        </li>

        <li data-bg-image="images/home-bg2.jpg">
            <div class="container">
                <div class="slide-content">
                    <small class="slide-subtitle">ONA IWA MIMO CHERUBIM AND SERAPHIM CHURCH OF NIGERIA AND OVERSEAS</small>
                    <h2 class="slide-title">Isaiah 35:8</h2>

                    <a href="blogs.html" class="bg-brown button cl-white fs-16">Welcome to Church</a>
                </div>
            </div>
        </li>
    </div>
</div>

<main class="main-content">

    <div class="container">
        <div class="row">
            <div class="oi-wrapper">
                <div class="col-md-6">
                    <div class="welcome-card pt-1">
                        <h3 class="fs-24 cl-black">WELCOME TO ONA IWA MIMO CHURCH OF CHRIST WHERE THE GLORY OF GOD SHINES!</h3>
                        <p class="fs-18">One Church is a diverse church family with multiple locations and multiple expressions. We are a church with a great history,
                             but even brighter future as we seek to reach our world through making disciples of Jesus, equipping leaders, and multiplying churches.
                            We believe that the church is not just a place to go, but a people to join as a community.
                        </p>

                        <div class="pt-2 w-btn">
                            <a href="history.html" class="fs-18 bg-purple">Read More <span class="fa fa-chevron-right"></span></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <img class="img-fluid" src="images/image@head.jpeg" alt="">
                </div>
            </div>
        </div>
    </div>

    <div class="events">
        <div class="container">
            <div class="event-wrapper">
                <div class="row">
                    <div class="col-12">
                        <h2 class="event-title text-center fs-24 cl-black">Upcoming events</h2>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="card">

                            <img class=" card-img-top" src="images/event1.jpg" alt="event">
                            <div class="card-body">
                                <div class="card-title fs-16 fw-bold">
                                    Annual Youth Convention
                                </div>
                                <div class="card-text">

                                </div>
                                <a href="events.html" class="fs-16 cstm-btn bg-purple cl-white">Read More <i class="fa fa-chevron-right"></i></a>
                            </div>
                        </div>

                    </div>
                    <div class="col-md-4">
                        <div class="card">

                            <img class="" src="images/event2.jpeg" alt="event">
                            <div class="card-body">
                                <div class="card-title fs-16 fw-bold">
                                    Annual Holy pilgrimage
                                    <p>powerful worship, prevailing prayer and life tramsforming word</p>
                                </div>
                                <div class="card-text">

                                </div>
                                <a href="events.html" class="fs-16 cstm-btn bg-purple cl-white">Read More <i class="fa fa-chevron-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card">

                            <img class=" card-img-top" src="images/event1.jpg" alt="event">
                            <div class="card-body">
                                <div class="card-title fs-16 fw-bold">
                                    Annual Youth Convention
                                </div>
                                <div class="card-text">

                                </div>
                                <a href="events.html" class="fs-16 cstm-btn bg-purple cl-white">Read More <i class="fa fa-chevron-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div> <!-- .container -->
    </div> <!-- section -->
</main> <!-- .main-content -->
@endsection

{{--  --}}
