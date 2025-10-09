<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ config('app.name') }} - Dashboard</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen flex">

  <!-- Sidebar -->
  <aside class="w-64 bg-indigo-700 text-white flex flex-col">
    <div class="p-4 text-2xl font-bold border-b border-indigo-500">
      🏠 HouseRental
    </div>

    <nav class="flex-1 p-4 space-y-2">
      <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded hover:bg-indigo-600">Dashboard</a>
      <a href="{{ route('properties.index') }}" class="block px-3 py-2 rounded hover:bg-indigo-600">Properties</a>
      <a href="{{ route('tenants.index') }}" class="block px-3 py-2 rounded hover:bg-indigo-600">Tenants</a>
      <a href="{{ route('bookings.index') }}" class="block px-3 py-2 rounded hover:bg-indigo-600">Bookings</a>
      <a href="{{ route('payments.index') }}" class="block px-3 py-2 rounded hover:bg-indigo-600">Payments</a>
    </nav>

    <div class="p-4 border-t border-indigo-500">
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="w-full text-left px-3 py-2 rounded bg-indigo-600 hover:bg-indigo-500">
          Logout
        </button>
      </form>
    </div>
  </aside>

  <!-- Main Content -->
  <main class="flex-1 p-6">
    <header class="mb-6 flex justify-between items-center">
      <h1 class="text-2xl font-semibold text-gray-800">@yield('title')</h1>
      <div class="text-gray-600">
        Welcome, {{ Auth::user()->name ?? 'Admin' }}
      </div>
    </header>

    <div class="bg-white p-6 rounded-lg shadow">
      @yield('content')
    </div>
  </main>

</body>
</html>
