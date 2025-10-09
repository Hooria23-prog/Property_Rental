<!-- resources/views/auth/login.blade.php -->
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Login - {{ config('app.name') }}</title>
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-100 flex items-center justify-center">
  <div class="max-w-4xl w-full bg-white rounded-2xl shadow-lg overflow-hidden grid grid-cols-1 md:grid-cols-2">
    <!-- Left image / promo panel (hidden on small screens) -->
    <div class="hidden md:block">
      <div class="h-full w-full bg-cover bg-center" style="background-image: url('/images/login-illustration.jpg')">
        <div class="h-full w-full bg-indigo-700 bg-opacity-60 p-8 flex flex-col justify-center">
          <h2 class="text-white text-3xl font-bold mb-2">Welcome Back!</h2>
          <p class="text-indigo-200 max-w-xs">Sign in to continue to {{ config('app.name') }} — secure and fast.</p>
        </div>
      </div>
    </div>

    <!-- Right: form -->
    <div class="p-8">
      <h1 class="text-2xl font-semibold mb-4">Sign in</h1>

      <!-- Session / status -->
      @if (session('status'))
        <div class="mb-4 text-sm text-green-700 bg-green-50 border border-green-100 p-3 rounded">
          {{ session('status') }}
        </div>
      @endif

      <!-- Validation errors -->
      @if ($errors->any())
        <div class="mb-4 text-sm text-red-700 bg-red-50 border border-red-100 p-3 rounded">
          <ul class="space-y-1">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
          <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
          <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                 class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm p-2 focus:outline-none focus:ring-2 focus:ring-indigo-200 focus:border-indigo-500" />
        </div>

        <div>
          <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
          <input id="password" name="password" type="password" required
                 class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm p-2 focus:outline-none focus:ring-2 focus:ring-indigo-200 focus:border-indigo-500" />
        </div>

        <div class="flex items-center justify-between text-sm">
          <label class="inline-flex items-center">
            <input type="checkbox" name="remember" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
            <span class="ml-2 text-gray-600">Remember me</span>
          </label>

          @if (Route::has('password.request'))
            <a href="{{ route('password.request') }}" class="text-indigo-600 hover:underline">Forgot password?</a>
          @endif
        </div>

        <div>
          <button type="submit" class="w-full py-2 rounded-lg bg-indigo-600 text-white font-semibold hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-300">
            Sign in
          </button>
        </div>
      </form>

      <p class="mt-4 text-center text-sm text-gray-600">
        Don't have an account?
        <a href="{{ route('register') }}" class="text-indigo-600 hover:underline">Register</a>
      </p>
    </div>
  </div>
</body>
</html>
