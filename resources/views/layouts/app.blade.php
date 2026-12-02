<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Training Institute</title>
    <style>
        body { font-family: sans-serif; max-width: 900px; margin: 0 auto; padding: 1rem; }
        nav a { margin-right: 1rem; }
        .success { background: #d4edda; padding: .75rem; margin: 1rem 0; }
        .errors { background: #f8d7da; padding: .75rem; margin: 1rem 0; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: .5rem; text-align: left; }
        label { display: block; margin-top: .75rem; }
        input[type=text], input[type=email], input[type=number], input[type=date], select, textarea { width: 100%; padding: .4rem; }
    </style>
</head>
<body>
    <nav>
        <a href="/students">Students</a>
        <a href="/courses">Courses</a>
    </nav>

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
</body>
</html>