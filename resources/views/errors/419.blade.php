@extends('layout.app')
@section('title', 'page not available')

@section('content')
<div class="container my-5 p-4">
    <div class="row">
        <div class="col-md-3"></div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h1 class="text-center text-danger text-uppercase display-2">oops <span class=" 	fa fa-refresh"></span></h1>
                </div>
                <div class="card-body p-3">
                    <h3 class="text-danger">Page have expired</h3>
                    <p class="text-danger">Go back to the page and refresh to continue</p>

                    <div class="text-center">
                        <a href="{{ route('welcome') }}" class="btn btn-rounded my-3 btn-dark">Go to back to previous page</a>
                    </div>

                </div>
            </div>

        </div>
        <div class="col-md-3"></div>
    </div>
</div>
@endsection

