<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Landing Page - PPLG SMK Negeri 2 Semarang</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800 font-sans">

    <header class="bg-blue-700 text-white p-6 shadow-md fixed w-full top-0 z-10">
        <div class="container mx-auto flex flex-col md:flex-row justify-between items-center">
            <h1 class="text-2xl font-bold tracking-wider">PPLG SMKN 2 SMG</h1>
            <nav class="mt-4 md:mt-0">
                <ul class="flex space-x-6 items-center">
                    <li><a href="#beranda" class="hover:text-yellow-300 transition">Beranda</a></li>
                    <li><a href="#content" class="hover:text-yellow-300 transition">Program</a></li>
                    <li><a href="#about" class="hover:text-yellow-300 transition">About Us</a></li>
                    <li><a href="{{ url('/greet/Asep/11/16') }}" class="hover:text-yellow-300 transition">Greet</a></li>
                    <li><a href="{{ url('/') }}" class="hover:text-yellow-300 transition">Welcome</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="mt-24"></div>

    <section id="content" class="container mx-auto my-12 p-8 bg-white rounded-xl shadow-lg border-t-4 border-blue-600">
        <h2 class="text-3xl font-extrabold text-center mb-6 text-gray-800">Pengembangan Perangkat Lunak dan Gim (PPLG)</h2>
        <p class="text-lg leading-relaxed text-center max-w-4xl mx-auto mb-8 text-gray-600">
            Selamat datang di halaman uji coba <em>routing</em> Laravel untuk jurusan Pengembangan Perangkat Lunak dan Gim (PPLG) di SMK Negeri 2 Semarang. Kami berfokus pada pengembangan teknologi modern, mulai dari merancang antarmuka hingga mengelola logika <em>backend</em> sistem informasi.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="p-6 bg-blue-50 rounded-lg text-center shadow-sm">
                <h3 class="font-bold text-xl mb-3 text-blue-800">Web Development</h3>
                <p class="text-gray-700">Membangun sistem informasi dan website interaktif menggunakan framework PHP modern.</p>
            </div>
            <div class="p-6 bg-blue-50 rounded-lg text-center shadow-sm">
                <h3 class="font-bold text-xl mb-3 text-blue-800">Mobile Apps</h3>
                <p class="text-gray-700">Perancangan aplikasi cerdas yang dapat diakses langsung dari genggaman <em>smartphone</em>.</p>
            </div>
            <div class="p-6 bg-blue-50 rounded-lg text-center shadow-sm">
                <h3 class="font-bold text-xl mb-3 text-blue-800">Game Development</h3>
                <p class="text-gray-700">Merancang alur dan logika permainan untuk menghasilkan pengalaman yang interaktif.</p>
            </div>
        </div>
    </section>

    <footer class="bg-gray-800 text-gray-300 text-center p-6 mt-16">
        <p>&copy; 2026 PPLG SMK Negeri 2 Semarang. Halaman untuk keperluan uji coba Routing Laravel.</p>
    </footer>
</body>
</html>