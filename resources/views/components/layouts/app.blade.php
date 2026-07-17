<!DOCTYPE html>
<html lang="en" data-theme="light" style="color-scheme: light;">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.8/css/dataTables.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.8/js/dataTables.min.js"></script>

    <style>

        :root {
            color-scheme: light only;
        }
        html, body {
            background-color: #f3f4f6 !important;
            color: #111827 !important;
        }
        
        [x-cloak] {
            display: none !important;
        }

        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .hide-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>

<body class="font-poppins bg-gray-100">

    <x-toast />

    @auth
        <div x-data="{ sidebarOpen: false }" class="flex h-screen overflow-hidden">

            {{-- Mobile backdrop --}}
            <div x-show="sidebarOpen" class="fixed inset-0 bg-black/50 z-30 lg:hidden" @click="sidebarOpen = false">
            </div>

            {{-- Sidebar --}}
            @include('partials.sidebar')

            {{-- Main area --}}
            <div class="flex flex-col flex-1 overflow-hidden relative">

                {{-- Header --}}
                @include('partials.header')

                {{-- Page content --}}
                <main id="main-content" class="flex-1 overflow-y-auto pt-16 hide-scrollbar h-screen">
                    {{ $slot }}
                </main>

            </div>
        </div>
    @else
        {{ $slot }}
    @endauth
    @include('partials.footer')

    {{-- Scroll to hide header script --}}
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            let lastScrollTop = 0;
            const header = $('#main-header');
            const mainContent = $('#main-content');
            const scrollThreshold = 50;

            mainContent.on('scroll', function() {
                let scrollTop = $(this).scrollTop();

                if (scrollTop > lastScrollTop && scrollTop > scrollThreshold) {
                    header.css('transform', 'translateY(-100%)');
                } else if (scrollTop < lastScrollTop) {
                    header.css('transform', 'translateY(0)');
                }

                lastScrollTop = scrollTop;
            });
        });
    </script>
</body>

</html>
