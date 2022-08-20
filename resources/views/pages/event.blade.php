@extends('layout.app')
@section('content')
<div class="page-head" data-bg-image="images/page-head-1.jpg">
    <div class="container">
        <h2 class="page-title">Events</h2>
    </div>
</div>

<main class="main-content">
    <div class="fullwidth-block">
        <div class="container">
            <h2 class="section-title">Upcoming Events</h2>

            <div class="row">
                @foreach ($events as $event)

                <div class="content col-md-4">
                    {{-- <ul class="event-list">
                        <li>
                            <img class="img-fluid" src="images/event1.jpg">
                            <h3 class="event-title"><a href="#">Youth Convention</a></h3>

                        </li>
                        <li>
                            <img class="img-fluid" src="images/event2.jpeg">
                            <h3 class="event-title"><a href="#">Holy Pilgrimage</a></h3>

                        </li>
                        <li>
                            <img class="img-fluid" src="images/event3.jpg">
                            <h3 class="event-title"><a href="#">Brigade Convention</a></h3>

                        </li>
                        <li>
                            <img class="img-fluid" src="images/event4.jpg">
                            <h3 class="event-title"><a href="#">National Student</a></h3>

                        </li>
                        <li>
                            <img class="img-fluid" src="images/event5.jpg">
                            <h3 class="event-title"><a href="#">Youth Week</a></h3>

                        </li>

                    </ul> --}}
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


            </div>
        </div>
    </div>
</main> <!-- .main-content -->

@endsection
{{--  --}}
