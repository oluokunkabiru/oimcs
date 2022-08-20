@extends('layout.app')
@section('title', 'Welcome')
@section('mtitle', setting('site.title'))
@section('mdescription', setting('site.description'))
@section('mimage', Voyager::Image(setting('site.logo')))

@section('content')
<!-- hero start -->
<div class="hero">
    <div class="slides">
        @foreach ($posts as $post)
        <li data-bg-image="{{ Voyager::Image($post->image) }}">
            <div class="container">
                <div class="slide-content">
                    <small class="slide-subtitle">
                        {{-- ONA IWA MIMO CHERUBIM AND SERAPHIM CHURCH OF NIGERIA AND OVERSEAS --}}
                        {!! $post->title !!}
                    </small>
                    <h2 class="slide-title">
                        {{-- And an highway shall be there... --}}
                        {!! $post->excerpt !!}

                    </h2>

                    <a href="{{ route('blog-details', [$post->id,$post->slug]) }}" class="bg-brown button cl-white fs-16">Read More</a>
                </div>
            </div>
        </li>
        @endforeach


        {{-- <li data-bg-image="images/home-bg2.jpg">
            <div class="container">
                <div class="slide-content">
                    <small class="slide-subtitle">ONA IWA MIMO CHERUBIM AND SERAPHIM CHURCH OF NIGERIA AND OVERSEAS</small>
                    <h2 class="slide-title">Isaiah 35:8</h2>

                    <a href="{{ route('blog') }}" class="bg-brown button cl-white fs-16">Welcome to Church</a>
                </div>
            </div>
        </li> --}}


    </div>
</div>

<main class="main-content">

    <div class="container">
        <div class="row">
            <div class="oi-wrapper">
{{-- <h3 class="fs-24 cl-black">
                            WELCOME TO ONA IWA MIMO CHURCH OF CHRIST WHERE THE GLORY OF GOD SHINES!</h3>
                        <p class="fs-18">One Church is a diverse church family with multiple locations and multiple expressions. We are a church with a great history,
                             but even brighter future as we seek to reach our world through making disciples of Jesus, equipping leaders, and multiplying churches.
                            We believe that the church is not just a place to go, but a people to join as a community.
                        </p> --}}
                                            {{-- <img class="img-fluid" src="images/image@head.jpeg" alt=""> --}}

                <div class="col-md-6">
                    <div class="welcome-card pt-1">




                        {!! setting('about-us.history') !!}

                        <div class="pt-2 w-btn">
                            <a href="{{ route('history') }}" class="fs-18 bg-purple">Read More <span class="fa fa-chevron-right"></span></a>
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

                    @foreach ($events as $event)
                    <div class="col-md-4">
                        <div class="card">

                            <img style="height:300px; object-fit:fill;" class=" card-img-top" src="{{ Voyager::image($event->image) }}" alt="event">
                            <div class="card-body">
                                <div class="card-title fs-16 fw-bold">
                                    {{-- Annual Youth Convention --}}
                                    {{ $event->name }}

                                </div>
                                <div class="card-text">
                                        {{ mb_strlen( strip_tags($event->description, '<b><i><u>') ) > 200 ? mb_substr(strip_tags($event->description, '<b><i><u>'), 0, 200) . ' ...' : strip_tags($event->description, '<b><i><u>') }}

                                </div>
                                <a href="{{ route('event-details', $event->id) }}" class="fs-16 cstm-btn bg-purple cl-white">Read More <i class="fa fa-chevron-right"></i></a>
                            </div>
                        </div>

                    </div>
                    @endforeach

                    {{-- <div class="col-md-4">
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
                    </div> --}}
                </div>
            </div>
        </div> <!-- .container -->
    </div> <!-- section -->
</main> <!-- .main-content -->
@endsection

{{--  --}}
