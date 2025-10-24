<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Solo Leveling Theme</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      background: radial-gradient(circle at center, #0a0a0f 0%, #000000 80%);
      background-attachment: fixed;
      overflow: hidden;
      font-family: 'Poppins', sans-serif;
    }
    .glow-text {
      text-shadow: 0 0 10px #00b4ff, 0 0 20px #00b4ff, 0 0 30px #00b4ff;
    }
    .shadow-aura {
      animation: aura 4s ease-in-out infinite alternate;
      filter: drop-shadow(0 0 30px #00b4ff);
    }
    @keyframes aura {
      from { opacity: 0.6; transform: scale(1); }
      to { opacity: 1; transform: scale(1.05); }
    }
  </style>
</head>
<body class="flex flex-col items-center justify-center min-h-screen text-white relative">

  <!-- Glowing aura -->
  <div class="absolute w-80 h-80 bg-blue-600/10 rounded-full blur-3xl shadow-aura"></div>
  <div class="bg-[url(C:\Users\Ashley Bryle Velasco\Pictures\Screenshots\igris.png)] ..."></div>

  <div class="z-10 text-center space-y-6 px-4">
    <h1 class="text-6xl md:text-7xl font-extrabold glow-text">Enter if You Dare!</h1>
    <h2 class="text-2xl md:text-3xl text-blue-400 font-semibold">Rise from the Shadows</h2>
    <p class="text-gray-400 max-w-md mx-auto">
      “To become the strongest, one must first walk through darkness alone.”
      <br>Welcome to your awakening, Hunter.
    </p>

    <div class="flex gap-4 justify-center mt-6">
      <a href="{{route("student")}}" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 rounded-lg font-medium transition shadow-lg shadow-blue-500/30">
        Enter the Gate
      </a>
    </div>
  </div>

  <!-- Optional silhouette figure -->
  <div class="absolute bottom-0 opacity-80">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 300" class="w-[400px] mx-auto shadow-aura">
      <path d="M180 280 L200 150 L220 280 Z" fill="#1e3a8a"/>
      <circle cx="200" cy="120" r="30" fill="#1e40af"/>
      <path d="M190 150 C160 180, 160 220, 190 250" stroke="#0ea5e9" stroke-width="6" fill="none"/>
      <path d="M210 150 C240 180, 240 220, 210 250" stroke="#0ea5e9" stroke-width="6" fill="none"/>
    </svg>
  </div>
<div> @yield('content')</div>
</body>
</html>
