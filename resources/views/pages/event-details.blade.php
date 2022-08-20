@extends('layout.app')
@section('content')
<div class="page-head" data-bg-image="images/page-head-1.jpg">
    <div class="container">
        <h2 class="page-title">Event -
    </div>
</div>
<section class="content-section container">
    <div class="mgt-2 mgb-2">
        <h3 class="mgt-2 fs-20 cl-black">{{ $event->name }}</h3>

    </div>

    {!! $event->description !!}
</section>
@endsection
