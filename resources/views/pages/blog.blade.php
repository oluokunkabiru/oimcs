@extends('layout.app')
@section('content')

<div class="page-head" data-bg-image="images/page-head-1.jpg">
    <div class="container">
        <h2 class="page-title">Watch Us Live</h2>
    </div>
</div>
<main class="main-content">
    <div class="fullwidth-block">
        <div class="container">

            <h6 style="margin-bottom: 40px" class="fs-22 text-center fw-xbold">Live Streaming</h6>

            <div class="row">

                <div class="col-md-6">

                        <video width="250" height="300" controls
                         src="https://www.youtube.com/channel/UCoiJKTzT4N8MXMXGVklKdzQ">
                    </video>

                </div>
                <hr>
                <div class="col-md-6">
                            <video width="250" height="300" controls
                             src="https://www.facebook.com/onaiwamimomultimediaunit/?ref=pages_you_manage">
                    </video>

                </div>
            </div>
        </div>
    </div>
</main> <!-- .main-content -->

@endsection
{{--  --}}
