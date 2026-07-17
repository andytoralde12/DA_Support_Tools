@props([
    'title',
    'description',
    'icon',
    'link',
])

<div class="bg-white rounded-md shadow-lg p-6 transition-all duration-300 hover:shadow-md hover:-translate-y-1 cursor-pointer">
    <div class="flex items-start gap-4">
        <!-- Icon -->
        <div class="bg-[#a1e870] rounded-xl p-4">
            @if($icon === 'users')
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2
                           c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857
                           M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0
                           M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            @elseif($icon === 'mail')
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8
                           M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
             @elseif($icon === 'ship')
                <svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2 16h20l-2 6H4l-2-6z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16V12h16v4" />
                    <rect x="14" y="8" width="4" height="4" rx="1" ry="1" stroke="currentColor" stroke-width="2" fill="none" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 8V4" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 4l-2 4 2 4 2-4-2-4z" />
                </svg>
            @elseif($icon === 'cursor')
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5" />
                </svg>
            @endif
        </div>

        <!-- Content -->
        <div class="flex-1">
            <h3 class="text-lg font-semibold text-gray-900">
                {{ $title }}
            </h3>
            <p class="text-gray-500 text-sm mt-1">
                {{ $description }}
            </p>
        </div>
    </div>

    <!-- Link -->
    <a href="{{ $link }}"
       class="text-[#92dc5f] text-sm font-medium mt-4 inline-block hover:text-indigo-700 transition-colors duration-200">
        View details →
    </a>
</div>
