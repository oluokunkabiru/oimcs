@extends('layout.app')
@section('content')

<div class="page-head" data-bg-image="images/page-head-1.jpg">
    <div class="container">
        <h2 class="page-title">Sermons</h2>
    </div>
</div>
{{--
    {{ mb_strlen( strip_tags($data->{$row->field}, '<b><i><u>') ) > 200 ? mb_substr(strip_tags($data->{$row->field}, '<b><i><u>'), 0, 200) . ' ...' : strip_tags($data->{$row->field}, '<b><i><u>') }}
     --}}
<main class="main-content">
    <div class="fullwidth-block">
        <div class="container">
            <div class="card-deck">
                @foreach ($sermons as $item)

                <div class="card">
                    <div class="card-body text-center embed-responsive embed-responsive-21by9">
                      {{-- <p class="card-text">Some text inside the first card</p> --}}

                      @php
                        preg_match("/^(?:http(?:s)?:\/\/)?(?:www\.)?(?:m\.)?(?:youtu\.be\/|youtube\.com\/(?:(?:watch)?\?(?:.*&)?v(?:i)?=|(?:embed|v|vi|user|shorts)\/))([^\?&\"'>]+)/",
                        $item->video,
                        $matches);

                        $video = array_reverse($matches);
                        $video = $video[0];
                       
                      @endphp
                      
                      <iframe class="embed-responsive-item" style="width:100%"
                      src="https://www.youtube.com/embed/{{ $video }}">
                      </iframe>

                      <div class="card-text">
                          {!! $item->description  !!}
                      </div>
                    </div>
                </div>
                @endforeach

                
            </div>
            <div class="row">

                </div>
                <!-- <div class="content col-md-4">
                    <h2 class="section-title">Sermons</h2>
                    <ul class="sermon-list large">
                        <li>
                            <img src="images/thumb-1-120.png" alt="">
                            <div class="sermon-detail">
                                <h3 class="sermon-title"><a href="#">I believe in god with all my heart</a></h3>
                                <div class="sermon-meta">
                                    <div class="minister"><i class="fa fa-user"></i> Alan Ray</div>
                                    <div class="date"><i class="fa fa-calendar"></i> 18 mar 2014</div>
                                </div>
                                <p>GOD IS GOOD</p>
                            </div>
                        </li>
                        <li>
                            <img src="images/thumb-2-120.jpg" alt="">
                            <div class="sermon-detail">
                                <h3 class="sermon-title"><a href="#">Trusting in jesus and god</a></h3>
                                <div class="sermon-meta">
                                    <div class="minister"><i class="fa fa-user"></i> David Clark</div>
                                    <div class="date"><i class="fa fa-calendar"></i> 18 mar 2014</div>
                                </div>
                                <p>GOD IS GOOD</p>
                            </div>
                        </li>
                        <li>
                            <img src="images/thumb-3-120.jpg" alt="">
                            <div class="sermon-detail">
                                <h3 class="sermon-title"><a href="#">Love your kids</a></h3>
                                <div class="sermon-meta">
                                    <div class="minister"><i class="fa fa-user"></i> anthony roberts</div>
                                    <div class="date"><i class="fa fa-calendar"></i> 18 mar 2014</div>
                                </div>
                                <p>GOD IS GOOD</p>
                            </div>
                        </li>
                        <li>
                            <img src="images/thumb-2-120.jpg" alt="">
                            <div class="sermon-detail">
                                <h3 class="sermon-title"><a href="#">Trusting in jesus and god</a></h3>
                                <div class="sermon-meta">
                                    <div class="minister"><i class="fa fa-user"></i> David Clark</div>
                                    <div class="date"><i class="fa fa-calendar"></i> 18 mar 2014</div>
                                </div>
                                <p>GOD IS GOOD</p>
                            </div>
                        </li>
                    </ul>

                    <h2 class="section-title">Latest sermons</h2>
                    <ul class="sermon-list">
                        <li>
                            <img src="images/small-thumb-1.jpg" alt="">
                            <div class="sermon-detail">
                                <h3 class="seremon-title"><a href="#">I believe in god with all my heart</a></h3>
                                <div class="sermon-meta">
                                    <div class="minister"><i class="fa fa-user"></i> Alan Ray</div>
                                    <div class="date"><i class="fa fa-calendar"></i> 18 mar 2014</div>
                                </div>
                            </div>
                        </li>
                        <li>
                            <img src="images/small-thumb-2.jpg" alt="">
                            <div class="sermon-detail">
                                <h3 class="sermon-title"><a href="#">Trusting in jesus and god</a></h3>
                                <div class="sermon-meta">
                                    <div class="minister"><i class="fa fa-user"></i> David Clark</div>
                                    <div class="date"><i class="fa fa-calendar"></i> 18 mar 2014</div>
                                </div>
                            </div>
                        </li>
                        <li>
                            <img src="images/small-thumb-3.jpg" alt="">
                            <div class="sermon-detail">
                                <h3 class="sermon-title"><a href="#">Love your kids</a></h3>
                                <div class="sermon-meta">
                                    <div class="minister"><i class="fa fa-user"></i> anthony roberts</div>
                                    <div class="date"><i class="fa fa-calendar"></i> 18 mar 2014</div>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div> -->
            </div>
        </div>
    </div>
</main> <!-- .main-content -->
@endsection
{{--  --}}
