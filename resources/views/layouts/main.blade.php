<!DOCTYPE html>
<html lang="en" class="scroll-smooth md:scroll-auto">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="icon" href="{{ asset('storage/img/Logo.png') }}" type="image/x-icon">
    @vite(['resources/css/app.css', 'resources/css/main.css'])
    <title>{{ $title }}</title>
</head>

<body>
    <header class="w-full bg-black-100 p-4">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <a href="{{ route('render_home') }}"><img src="{{ asset('storage/img/logo/Suda.png') }}" class="mx-auto w-full"></a>
                <nav class="flex space-x-12">
                    <a href="#theme"
                        class="font-londrina hover:text-blue-200 transition text-4xl text-red-1000">Theme</a>
                    <a href="#info"
                        class="font-londrina hover:text-blue-200 transition text-4xl text-red-1000">Info</a>
                    <a href="#about"
                        class="font-londrina hover:text-blue-200 transition text-4xl text-red-1000">About</a>
                </nav>
            </div>
        </div>
        </div>
    </header>
    @yield('background1')
    @yield('themetextblock')
    @yield('BlockContainer1')
    @yield('BlockContainer2')
    @yield('BlockContainer3')
    @yield('background2')
    @yield('infotextblock')
    @yield('infomaincontent')
    @yield('background3')
    @yield('abouttextblock')
    @yield('aboutmaincontent')
    @include('layouts.incs.footer')
    <script>
        const anchors = document.querySelectorAll('a[href*="#"]')
        for (let anchor of anchors) {
            anchor.addEventListener('click', function(e) {
                e.preventDefault()

                const blockID = anchor.getAttribute('href').substr(1)

                document.getElementById(blockID).scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                })
            })
        }
    </script>
</body>

</html>
