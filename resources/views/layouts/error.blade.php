<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('error_code') @yield('title')</title>
    <style>
        body {
            text-align: center;
            padding: 50px;
            font-family: "Helvetica", "Arial", sans-serif;
        }
        h1 {
            font-size: 50px;
        }
        body {
            font: 20px Helvetica, sans-serif;
            color: #333;
        }
        article {
            display: block;
            text-align: left;
            width: 650px;
            margin: 0 auto;
        }
        a {
            color: #dc8100;
            text-decoration: none;
        }
        a:hover {
            color: #333;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <article>
        <h1>@yield('error_code') @yield('heading')</h1>
        <div>
            <p>@yield('message') atau klik <a href="{{ url('index') }}">disini</a> untuk kembali dulu!</p>
            <p>&mdash; Tim Support</p>
        </div>
    </article>
</body>
</html>