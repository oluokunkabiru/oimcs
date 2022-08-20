<footer class="site-footer">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <div class="widget">
                    <p class="widget-title">Our address</p>
                    <h4>ONA IWA MIMO CHERUBIM AND SERAPHIM OF NIGERIA ANDS OVERSEAS</h4>
                    <ul class="address">
                        <li><i class="fa fa-map-marker fs-20"></i> P.O. BOX 15, TEMPLE OBAAGO, IGBOHO, OYO STATE</li>
                        <li><i class="fa fa-phone fs-20"></i> (234) 8064093693</li>
                        <li><i class="fa fa-envelope fs-18"></i> oimcschurch@gmail.com</li>
                    </ul>
                </div>
            </div>

            <div class="col-md-3">

            </div>

            <div class="col-md-5">

                <div class="widget">
                    <h3 class="widget-title">Contact us</h3>
                    <form action="{{ route('contact') }}" method="POST" class="contact-form">
                        <div class="row">
                            @csrf
                            <div class="col-md-6">
                                <label>Name</label>
                                <input type="text" name="name" placeholder="e.g John Mike">
                                @if ($errors->has('name'))
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $errors->first('name') }}</strong>
                                                </span>
                                             @endif
                            </div>
                            <div class="col-md-6">
                                <label>Email</label>
                                <input type="email" name="email" placeholder="you@example.com">
                                @if ($errors->has('email'))
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $errors->first('email') }}</strong>
                                                </span>
                                             @endif
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <textarea cols="20" name="message" rows="5" class="form-control textarea" placeholder="Enter your message..."></textarea>
                                @if ($errors->has('message'))
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $errors->first('message') }}</strong>
                                </span>
                             @endif
                            </div>

                        </div>
                        <div class="text-center">
                            <input  class="w-100" type="submit" value="Send message">
                        </div>

                    </form>
                </div>
            </div>


        </div> <!-- .row -->
        <div align="center">
       <p class="colophon">&copy; 2021 - {{ date('Y') }} Ade Oluwatayo. All right reserved</p>
        </div>
    </div><!-- .container -->
</footer> <!-- .site-footer -->
