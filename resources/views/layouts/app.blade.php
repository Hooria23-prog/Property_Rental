<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>{{ config('app.name') }} - @yield('title')</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen flex">

  <!-- Sidebar -->
  <aside class="w-64 bg-indigo-700 text-white flex-shrink-0">
    <div class="p-4 text-2xl font-bold border-b border-indigo-500">
      🏠 {{ config('app.name', 'RentalMS') }}
    </div>
    <nav class="mt-4">
      <a href="{{ route('dashboard') }}" class="block px-4 py-2 hover:bg-indigo-600">Dashboard</a>
      <a href="{{ route('properties.index') }}" class="block px-4 py-2 hover:bg-indigo-600">Properties</a>
      <a href="{{ route('tenants.index') }}" class="block px-4 py-2 hover:bg-indigo-600">Tenants</a>
      <a href="{{ route('contracts.index') }}" class="block px-4 py-2 hover:bg-indigo-600">Contracts</a>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="w-full text-left px-4 py-2 hover:bg-indigo-600">Logout</button>
      </form>
    </nav>
  </aside>

  <!-- Main content -->
  <main class="flex-1 p-6">
    <header class="flex justify-between items-center mb-6">
      <h1 class="text-2xl font-semibold text-gray-700">@yield('title')</h1>
      <span class="text-gray-500">Welcome, {{ Auth::user()->name ?? 'User' }}</span>
    </header>

    @if (session('success'))
      <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
        {{ session('success') }}
      </div>
    @endif

    @yield('content')
  </main>
</body>
</html>
