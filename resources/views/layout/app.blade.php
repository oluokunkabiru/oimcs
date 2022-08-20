<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta property="og:url"                content="{{ Request::url() }}" />
        <meta property="og:type"               content="website" />
        <meta property="og:title"              content="@yield('mtitle')" />
        <meta property="og:description"        content="@yield('mdescription')" />
        <meta property="og:image"              content="@yield('mimage')" />

    <title>{{ setting('site.title') }} - @yield('title')</title>

    @include('layout.style')
    
    @yield('style')
</head>
<body>
    <div class="site-content">

    @include('layout.header')
    @yield('content')
    @include('layout.footer')
    </div>
    @include('layout.script')
    @yield('script')
</body>
</html>
