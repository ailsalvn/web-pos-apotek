<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"
        integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g=="
        crossorigin="anonymous" referrerpolicy="no-referrer">

    <!-- Froala Editor CSS -->
    <link href="https://cdn.jsdelivr.net/npm/froala-editor@latest/css/froala_editor.pkgd.min.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="{{ asset('css/listFroala.css') }}">

    @vite('resources/css/app.css')
    @vite('resources/js/app.js')

    <title>{{ $title ?? config('app.name') }}</title>

    <style>
        /* Sidebar mobile */
        .sidebar-closed {
            width: 0;
            visibility: hidden;
            padding: 0 !important;
            overflow: hidden !important;
        }

        @media (min-width: 1024px) {
            .sidebar-closed {
                width: max-content;
                min-width: 250px;
                visibility: visible;
                padding: 1.5rem 1rem !important;
                overflow: auto !important;
            }
        }

        .sidebar-open {
            width: 250px;
            visibility: visible;
        }
    </style>
</head>

<body class="bg-gray-100">