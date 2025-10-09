<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Property Rental AirBNB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body, html {
            margin: 0;
            padding: 0;
            height: 100%;
            overflow: hidden;
        }
        .slideshow {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            z-index: -1;
        }
        .slideshow img {
            position: absolute;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0;
            animation: slideShow 12s infinite;
        }
        .slideshow img:nth-child(1) { animation-delay: 0s; }
        .slideshow img:nth-child(2) { animation-delay: 3s; }
        .slideshow img:nth-child(3) { animation-delay: 6s; }
        .slideshow img:nth-child(4) { animation-delay: 9s; }

        @keyframes slideShow {
            0% { opacity: 0; }
            10% { opacity: 1; }
            25% { opacity: 1; }
            35% { opacity: 0; }
            100% { opacity: 0; }
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen bg-black">
    <!-- Background Slideshow -->
    <div class="slideshow">
        <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1350&q=80" alt="House 1">
        <img src="https://images.unsplash.com/photo-1570129477492-45c003edd2be?auto=format&fit=crop&w=1350&q=80" alt="House 2">
        <img src="https://images.unsplash.com/photo-1505691938895-1758d7feb511?auto=format&fit=crop&w=1350&q=80" alt="Building 1">
        <img src="https://images.unsplash.com/photo-1599423300746-b62533397364?auto=format&fit=crop&w=1350&q=80" alt="Building 2">
    </div>

    <!-- Overlay Content -->
    <div class="relative z-10 text-center text-white bg-black/50 p-8 rounded-xl">
        <h1 class="text-4xl md:text-6xl font-bold mb-6 drop-shadow-lg">
            Property Rental AirBNB by Hooria Khan
        </h1>

        @auth
            <a href="{{ url('/dashboard') }}">
                <button class="px-8 py-3 bg-green-600 text-white text-xl rounded-xl shadow-lg hover:bg-green-700 transition">
                    Go to Dashboard →
                </button>
            </a>
        @else
            <a href="{{ route('login') }}">
                <button class="px-8 py-3 bg-blue-600 text-white text-xl rounded-xl shadow-lg hover:bg-blue-700 transition">
                    Next →
                </button>
            </a>
        @endauth
    </div>
</body>
</html>
