<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Books Dashboard</title>
  @vite('resources/css/app.css')
  <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
</head>

<body class="bg-[#f7f1e8] text-gray-800 font-sans min-h-screen">

  <!-- Navbar -->
  <header class="flex justify-between items-center px-12 py-6">
    <h1 class="text-4xl font-bold tracking-wide text-[#3a2e2a]">LITERAL</h1>
    <nav class="flex items-center gap-6">
      <button class="px-5 py-2.5 bg-[#d8b889] text-white rounded-full shadow hover:bg-[#c9a877] transition">Books</button>
      <button class="px-5 py-2.5 border border-gray-300 text-gray-700 rounded-full hover:bg-gray-100 transition">Audiobooks</button>
      <div class="flex items-center gap-5 ml-8">
        <i class="ri-notification-3-line text-2xl text-gray-700"></i>
        <img src="https://placehold.co/40x40" class="w-10 h-10 rounded-full border border-gray-300" alt="Profile">
      </div>
    </nav>
  </header>

  <!-- Main Section -->
  <main class="px-12 py-10 flex justify-between items-start">
    <!-- Left Section -->
    <div class="w-1/3">
      <h2 class="text-4xl font-semibold mb-2">New & Trending</h2>
      <p class="text-gray-500 mb-5">Explore new worlds from authors</p>
      <input type="text" placeholder="Titles, author, or topics"
        class="w-full px-5 py-3 rounded-xl border border-gray-300 bg-white placeholder:text-gray-400 focus:ring-2 focus:ring-[#d8b889] outline-none">
    </div>

    <!-- Center Section -->
    <div class="w-1/3 flex justify-center">
      <img src="https://placehold.co/250x350?text=Book+Cover"
        alt="Main Book"
        class="rounded-xl shadow-xl hover:-translate-y-1 transition-transform duration-300">
    </div>

    <!-- Right Section -->
    <div class="w-1/3 flex flex-col gap-8 items-end">
      <!-- Author of the Week -->
      <div class="flex items-center gap-4">
        <span class="text-sm text-gray-500 rotate-90 whitespace-nowrap">Author of the Week</span>
        <div class="bg-[#d8b889] rounded-xl px-5 py-4 flex items-center gap-4 shadow-md text-white">
          <img src="https://placehold.co/60x60" class="rounded-full border-2 border-white" alt="Author">
          <div>
            <h4 class="font-semibold text-lg">Stephen King</h4>
            <p class="text-sm opacity-90">78 books</p>
          </div>
        </div>
      </div>

      <!-- Last Listened -->
      <div class="flex items-center gap-4">
        <span class="text-sm text-gray-500 rotate-90 whitespace-nowrap">Last Listened</span>
        <div class="bg-white rounded-xl p-5 flex flex-col items-center shadow-md w-44">
          <img src="https://placehold.co/80x80?text=Audio" class="rounded-md mb-3 shadow-sm" alt="Audio">
          <p class="font-medium text-center text-sm mb-2">False Witness</p>
          <button class="w-10 h-10 rounded-full bg-[#d8b889] text-white text-lg flex items-center justify-center hover:bg-[#c5a773] transition">▶</button>
        </div>
      </div>
    </div>
  </main>

  <!-- Bottom Shelf -->
  <section class="bg-white mt-14 mx-12 rounded-3xl shadow-lg p-8">
    <h3 class="text-sm uppercase tracking-widest text-gray-400 text-center mb-8">Recent Bestsellers</h3>
    <div class="flex justify-center gap-12">
      <!-- Book Card -->
      <div class="flex flex-col items-center w-40">
        <img src="https://placehold.co/120x180?text=Book" class="rounded-lg shadow" alt="">
        <p class="mt-3 text-sm font-medium text-center text-gray-800">False Witness: A Novel</p>
        <button class="mt-2 text-sm bg-[#d8b889] text-white px-4 py-1.5 rounded-full hover:bg-[#c5a773] transition">Buy Now</button>
      </div>

      <div class="flex flex-col items-center w-40">
        <img src="https://placehold.co/120x180?text=Book" class="rounded-lg shadow" alt="">
        <p class="mt-3 text-sm font-medium text-center text-gray-800">Malibu Rising</p>
        <button class="mt-2 text-sm bg-[#d8b889] text-white px-4 py-1.5 rounded-full hover:bg-[#c5a773] transition">Buy Now</button>
      </div>

      <div class="flex flex-col items-center w-40">
        <img src="https://placehold.co/120x180?text=Book" class="rounded-lg shadow" alt="">
        <p class="mt-3 text-sm font-medium text-center text-gray-800">Black Ice</p>
        <button class="mt-2 text-sm bg-[#d8b889] text-white px-4 py-1.5 rounded-full hover:bg-[#c5a773] transition">Buy Now</button>
      </div>
    </div>
  </section>

</body>
</html>
