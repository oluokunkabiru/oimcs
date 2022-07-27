@extends('layouts.app')
@section('title', 'You are not autorised to view this page')
@section('content')
<section class="section">
    <div class="section-header">
        <h1 class="text-center font-weight-bold text-danger">Unauthorised</h1>
    </div>
<div class="container">
    <div class="card">
        <h3 class="text-center font-weight-bold text-danger"> Not permitted </h3>

        <div class="card-body">
            <div class="text-center p-3"><i class="fa fa-lock display-1"></i></div>
                <h1 class="text-danger text-center">You are not authorised to view this page</h1>

        </div>
    </div>
</div>
@endsection

