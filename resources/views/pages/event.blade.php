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
            <div class="row">
                <div class="content col-md-8">
                    <h2 class="section-title">Upcoming Events</h2>
                    <ul class="event-list">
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

                    </ul>
                </div>

            </div>
        </div>
    </div>
</main> <!-- .main-content -->

@endsection
{{--  --}}
