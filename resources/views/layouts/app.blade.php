<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Aplikasi - RS Budi Kemuliaan</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-[Poppins] bg-[#f0f9f4]">

  <nav class="bg-white shadow-[0_2px_15px_rgba(25,135,84,0.1)] sticky top-0 z-50">
    <div class="container mx-auto px-4">
      <div class="flex justify-between items-center h-16">
        <a class="text-[#198754] font-bold text-xl flex items-center gap-2" href="{{ url('/') }}">
          <i class="bi bi-hospital text-2xl"></i> Rumah Sakit Budi Kemuliaan
        </a>

        <button class="lg:hidden text-gray-500 focus:outline-none">
          <i class="bi bi-list text-2xl"></i>
        </button>

        <div class="hidden lg:flex space-x-8">
          <a class="text-[#198754] font-bold hover:text-[#146c43] transition-colors" href="{{ url('/login') }}">
            Login
          </a>
        </div>
      </div>
    </div>
  </nav>

  <main>
    @yield('content')
  </main>

</body>

</html>