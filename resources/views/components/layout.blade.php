@props([
    'title' => 'AS'
])


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <title>{{ $title }}</title>

    <style>
        nav > a {
            color: rgb(131, 131, 247);
        }

        .max-w-400 {
            max-width: 400px;
            margin: auto;
        }

        .card {
            background: #e3e3e3; 
            padding: 1rem; 
            text-align: center;
        }
    </style>
</head>

<body class="bg-gray-700 p-6 max-w-xl mx-auto">

    <nav class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
        <a href="/" class="text-lg font-semibold tracking-tight text-slate-900">Home</a>
        <a href="/about" class="text-sm font-medium text-slate-600 transition-colors hover:text-slate-950">About</a>
        <a href="/contact" class="rounded-lg bg-slate-900 px-3.5 py-2 text-sm font-medium text-white transition-colors hover:bg-slate-800">Contact</a>
    </nav>
    
    <main>

        {{ $slot }}

    </main>

</body>
</html>