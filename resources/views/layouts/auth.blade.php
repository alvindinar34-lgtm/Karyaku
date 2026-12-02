<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title') - KARYAKU</title>
    <link rel="stylesheet" href="{{ asset('css/karyaku.css') }}">
</head>

<body>
    <div class="auth">
        <div class="auth-art">
            <div class="art-photo" style="background-image:url('{{ asset('images/school-hero.jpg') }}')"></div>
            <a href="{{ route('home') }}" class="logo">KARYA<i>KU</i></a>
            <h2>Karya terbaikmu, <em>layak dilihat.</em></h2>
            <span class="small" style="color:#a8b3d4">Create • Share • Inspire</span>
        </div>
        <div class="auth-form">
            <div class="box">@yield('form')</div>
        </div>
    </div>
</body>

</html>
