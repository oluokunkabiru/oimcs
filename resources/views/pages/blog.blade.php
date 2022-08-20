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
                @foreach ($blogs as $item)
                    <div class="col-md-4">
                        <div class="card">

                            <img style="height:300px; object-fit:fill;" class=" card-img-top" src="{{ Voyager::image($item->image) }}" alt="event">
                            <div class="card-body">
                                <div class="card-title fs-16 fw-bold">
                                    {{-- Annual Youth Convention --}}
                                    {{ $item->title }}

                                </div>
                                <div class="card-text">
                                        {{ mb_strlen( strip_tags($item->excerpt, '<b><i><u>') ) > 500 ? mb_substr(strip_tags($item->excerpt, '<b><i><u>'), 0, 500) . ' ...' : strip_tags($item->excerpt, '<b><i><u>') }}

                                </div>
                                <a href="{{ route('blog-details', $item->slug) }}" class="fs-16 cstm-btn bg-purple cl-white">Read More <i class="fa fa-chevron-right"></i></a>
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
