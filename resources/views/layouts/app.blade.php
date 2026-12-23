<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - Training Institute</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f5f6fa; color: #222; margin: 0; }
        main { max-width: 1100px; margin: 0 auto; padding: 1rem; }
        nav { padding: 1rem; background: #fff; border-bottom: 1px solid #e5e7eb; }
        nav a { margin-right: 1rem; }
        .success { background: #d4edda; padding: .75rem; margin: 1rem 0; }
        .errors { background: #f8d7da; padding: .75rem; margin: 1rem 0; }
        table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,0.08); overflow: hidden; }
        th, td { padding: .7rem .9rem; text-align: left; border-bottom: 1px solid #e5e7eb; }
        th { background: #2d3748; color: #fff; }
        tbody tr:hover { background: #f0f4ff; }
        input[type=search], input[type=text], input[type=email], input[type=password], input[type=number], input[type=date], select, textarea {
            padding: .5rem .6rem;
            border: 1px solid #cbd5e0;
            border-radius: 4px;
            width: 280px;
            max-width: 100%;
            box-sizing: border-box;
        }
        .form-group { margin: 1rem 0; }
        .form-group label { display: block; font-weight: bold; margin-bottom: .35rem; }
        label { display: block; margin-top: .75rem; }
        button, .btn {
            padding: .45rem .8rem;
            border: 1px solid #cbd5e0;
            border-radius: 4px;
            background: #fff;
            color: #222;
            cursor: pointer;
            font: inherit;
            text-decoration: none;
            display: inline-block;
        }
        button:hover, .btn:hover { background: #edf2f7; }
        button:disabled { opacity: .5; cursor: not-allowed; }
        .btn-danger { background: #e53e3e; color: #fff; border-color: #e53e3e; }
        .btn-danger:hover:not(:disabled) { background: #c53030; border-color: #c53030; }
        .inline-form { display: inline; }
        a { color: #2b6cb0; text-decoration: none; margin-right: .4rem; }
        a:hover { text-decoration: underline; }
        #student-pagination { display: flex; align-items: center; gap: .8rem; margin-top: 1rem; }
    </style>
</head>
<body>
   
<nav>
    @guest
        <a href="/login">Login</a>
        <a href="/register">Register</a>
    @endguest

    @auth
        <a href="/students">Students</a>
        <a href="/courses">Courses</a>

        <span>Welcome, {{ Auth::user()->name }}</span>

        <form action="/logout" method="POST" class="inline-form">
            @csrf
            <button type="submit">Logout</button>
        </form>
    @endauth
</nav>

<main>
    <h1>@yield('title')</h1>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="errors">
            <h3>Please fix the following errors:</h3>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>
</body>
</html>