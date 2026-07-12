<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ env('APP_NAME') }}|Page Not Found</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        img {
            width: 50%;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <h1 class="text-muted font-italic mb-3">Internal Server Error</h1>
        </div>
        <img src="{{ asset('500.svg') }}" class="rounded mx-auto d-block" alt="Page Not Found">
    </div>
</body>
</html>
