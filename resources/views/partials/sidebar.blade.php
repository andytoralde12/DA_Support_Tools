<aside
    x-show="sidebarOpen"
    @click.outside="sidebarOpen = false"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="-translate-x-full"
    x-transition:enter-end="translate-x-0"
    x-transition:leave="transition ease-in duration-300"
    x-transition:leave-start="translate-x-0"
    x-transition:leave-end="-translate-x-full"
    class="fixed top-0 left-0 z-50 w-64 h-screen bg-white border-r border-gray-300 lg:hidden"
>
    <div class="h-full px-3 py-4 overflow-y-auto">
      
        <a class="flex items-center gap-4 border-b-2 border-gray-200 pb-2 mb-4" href="{{ route('dashboard.home') }}">
            <img src="{{ asset('Images/DA.png') }}" alt="Logo" class="w-12 h-auto">
            <div>
                <h3 class="text-sm font-bold text-[#1e1e1e]">
                    DA SUPPORT SYSTEM
                </h3>
            </div>
        </a>

        <ul class="space-y-2 font-medium">
            
            <li>
                <a href="{{ route('dashboard.home') }}"
                   class="group flex items-center px-2 py-2 rounded-md transition-colors
                   {{ request()->routeIs('dashboard.home')
                       ? 'text-[#1e1e1e] bg-gray-100'
                       : 'text-[#1e1e1e] hover:bg-gray-200 hover:text-[#1e1e1e]' }}">
                    
                    <svg class="w-5 h-5 transition duration-75 group-hover:text-[#1e1e1e]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                    </svg>
                    <span class="ml-3">Dashboard</span>
                </a>
            </li>
            
            @role('sad|csl')
                <li>
                    <a href="{{ route('users.index') }}"
                       class="group flex items-center px-2 py-2 rounded-md transition-colors
                       {{ request()->routeIs('users.index')
                           ? 'text-[#1e1e1e] bg-gray-100'
                           : 'text-[#1e1e1e] hover:bg-gray-100 hover:text-[#1e1e1e]' }}">
                        
                        <svg class="w-5 h-5 transition duration-75 group-hover:text-[#1e1e1e]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                        <span class="ml-3">User Management</span>
                    </a>
                </li>
            @endrole

            @php
                $rpActive = request()->routeIs('roles.*', 'permissions.*');
            @endphp
            @role('sad')
                <li x-data="{ open: {{ $rpActive ? 'true' : 'false' }} }">
                    <button
                        @click="open = !open"
                        class="group flex items-center justify-between w-full px-2 py-2 rounded-md transition-colors
                        {{ $rpActive
                            ? 'text-[#1e1e1e] bg-gray-100'
                            : 'text-[#1e1e1e] hover:bg-gray-100 hover:text-[#1e1e1e]' }}"
                    >
                        <span class="flex items-center">
                            <svg class="w-5 h-5 transition duration-75 group-hover:text-[#1e1e1e]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.149.894c.07.424.384.764.78.93.398.164.855.142 1.205-.108l.737-.527a1.125 1.125 0 0 1 1.45.12l.773.774c.39.389.44 1.002.12 1.45l-.527.737c-.25.35-.272.806-.107 1.204.165.397.505.71.93.78l.893.15c.543.09.94.559.94 1.109v1.094c0 .55-.397 1.02-.94 1.11l-.894.149c-.424.07-.764.383-.929.78-.165.398-.143.854.107 1.204l.527.738c.32.447.269 1.06-.12 1.45l-.774.773a1.125 1.125 0 0 1-1.449.12l-.738-.527c-.35-.25-.806-.272-1.203-.107-.398.165-.71.505-.781.929l-.149.894c-.09.542-.56.94-1.11.94h-1.094c-.55 0-1.019-.398-1.11-.94l-.148-.894c-.071-.424-.384-.764-.781-.93-.398-.164-.854-.142-1.204.108l-.738.527c-.447.32-1.06.269-1.45-.12l-.773-.774a1.125 1.125 0 0 1-.12-1.45l.527-.737c.25-.35.272-.806.108-1.204-.165-.397-.506-.71-.93-.78l-.894-.15c-.542-.09-.94-.56-.94-1.109v-1.094c0-.55.398-1.02.94-1.11l.894-.149c.424-.07.765-.383.93-.78.165-.398.143-.854-.108-1.204l-.526-.738a1.125 1.125 0 0 1 .12-1.45l.773-.773a1.125 1.125 0 0 1 1.45-.12l.737.527c.35.25.807.272 1.204.107.397-.165.71-.505.78-.929l.15-.894Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                            <span class="ml-3 text-left">Role &amp; Permissions</span>
                        </span>

                        <svg
                            :class="{ 'rotate-180': open }"
                            class="w-5 h-5 transition-transform"
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m19 9-7 7-7-7"/>
                        </svg>
                    </button>

                    <ul x-show="open" x-transition class="mt-1 space-y-1" x-cloak>
                        <li>
                            <a href="{{ route('roles.index') }}"
                               class="block px-2 py-2 rounded-md transition-colors
                               {{ request()->routeIs('roles.*')
                                   ? 'text-[#1e1e1e] bg-gray-100'
                                   : 'text-[#1e1e1e] hover:bg-gray-100 hover:text-[#1e1e1e]' }}">
                                Roles
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('permissions.index') }}"
                               class="block px-2 py-2 rounded-md transition-colors
                               {{ request()->routeIs('permissions.*')
                                   ? 'text-[#1e1e1e] bg-gray-100'
                                   : 'text-[#1e1e1e] hover:bg-gray-100 hover:text-[#1e1e1e]' }}">
                                Permissions
                            </a>
                        </li>
                    </ul>
                </li>
            @endrole
        </ul>
    </div>
</aside>

<!-- Desktop Sidebar -->
<aside class="hidden lg:block w-72 h-screen bg-white border-r border-gray-300 z-60">
    <div class="h-full px-3 py-2 overflow-y-auto">
        <a class="flex items-center gap-4 border-b-2 border-gray-200 pb-2" href="{{ route('dashboard.home') }}">
            <img src="{{ asset('Images/DA.png') }}" alt="Logo" class="w-14 h-auto">
            <div>
                <h3 class="text-md font-bold text-[#1e1e1e]">
                    DA SUPPORT SYSTEM
                </h3>
            </div>
        </a>
        <ul class="space-y-2 font-medium mt-4">
            
            <li>
                <a href="{{ route('dashboard.home') }}"
                class="group flex items-center px-2 py-2 rounded-md transition-colors
                {{ request()->routeIs('dashboard.home')
                        ? 'text-[#1e1e1e] bg-gray-100'
                        : 'text-[#1e1e1e] hover:bg-gray-200 hover:text-[#1e1e1e]' }}">
                    
                    <svg class="w-5 h-5 transition duration-75 group-hover:text-[#1e1e1e]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                    </svg>

                    <span class="ml-3">Dashboard</span>
                </a>
            </li>
            
            @role('sad|csl')
                <li>
                    <a href="{{ route('users.index') }}"
                    class="group flex items-center px-2 py-2 rounded-md transition-colors
                    {{ request()->routeIs('users.index')
                            ? 'text-[#1e1e1e] bg-gray-100'
                            : 'text-[#1e1e1e] hover:bg-gray-100 hover:text-[#1e1e1e]' }}">
                        
                        <svg class="w-5 h-5 transition duration-75 group-hover:text-[#1e1e1e]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                        <span class="ml-3">User Management</span>
                    </a>
                </li>
            @endrole

            @php
                $rpActive = request()->routeIs('roles.*', 'permissions.*');
            @endphp
            @role('sad')
                <li x-data="{ open: {{ $rpActive ? 'true' : 'false' }} }">
                    <button
                        @click="open = !open"
                        class="group flex items-center justify-between w-full px-2 py-2 rounded-md transition-colors
                        {{ $rpActive
                            ? 'text-[#1e1e1e] bg-gray-100'
                            : 'text-[#1e1e1e] hover:bg-gray-100 hover:text-[#1e1e1e]' }}"
                    >
                        <span class="flex items-center">
                            <svg class="w-5 h-5 transition duration-75 group-hover:text-[#1e1e1e]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.149.894c.07.424.384.764.78.93.398.164.855.142 1.205-.108l.737-.527a1.125 1.125 0 0 1 1.45.12l.773.774c.39.389.44 1.002.12 1.45l-.527.737c-.25.35-.272.806-.107 1.204.165.397.505.71.93.78l.893.15c.543.09.94.559.94 1.109v1.094c0 .55-.397 1.02-.94 1.11l-.894.149c-.424.07-.764.383-.929.78-.165.398-.143.854.107 1.204l.527.738c.32.447.269 1.06-.12 1.45l-.774.773a1.125 1.125 0 0 1-1.449.12l-.738-.527c-.35-.25-.806-.272-1.203-.107-.398.165-.71.505-.781.929l-.149.894c-.09.542-.56.94-1.11.94h-1.094c-.55 0-1.019-.398-1.11-.94l-.148-.894c-.071-.424-.384-.764-.781-.93-.398-.164-.854-.142-1.204.108l-.738.527c-.447.32-1.06.269-1.45-.12l-.773-.774a1.125 1.125 0 0 1-.12-1.45l.527-.737c.25-.35.272-.806.108-1.204-.165-.397-.506-.71-.93-.78l-.894-.15c-.542-.09-.94-.56-.94-1.109v-1.094c0-.55.398-1.02.94-1.11l.894-.149c.424-.07.765-.383.93-.78.165-.398.143-.854-.108-1.204l-.526-.738a1.125 1.125 0 0 1 .12-1.45l.773-.773a1.125 1.125 0 0 1 1.45-.12l.737.527c.35.25.807.272 1.204.107.397-.165.71-.505.78-.929l.15-.894Z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                            <span class="ml-3 text-left">Role &amp; Permissions</span>
                        </span>

                        <svg
                            :class="{ 'rotate-180': open }"
                            class="w-5 h-5 transition-transform"
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m19 9-7 7-7-7"/>
                        </svg>
                    </button>

                    <ul x-show="open" x-transition class="mt-1 space-y-1" x-cloak>
                        <li>
                            <a href="{{ route('roles.index') }}"
                            class="block px-9.5 py-2 rounded-md transition-colors
                            {{ request()->routeIs('roles.*')
                                    ? 'text-[#1e1e1e] bg-gray-100'
                                    : 'text-[#1e1e1e] hover:bg-gray-100 hover:text-[#1e1e1e]' }}">
                                Roles
                            </a>
                        </li>

                        <li>
                            <a href="{{ route('permissions.index') }}"
                            class="block px-9.5 py-2 rounded-md transition-colors
                            {{ request()->routeIs('permissions.*')
                                    ? 'text-[#1e1e1e] bg-gray-100'
                                    : 'text-[#1e1e1e] hover:bg-gray-100 hover:text-[#1e1e1e]' }}">
                                Permissions
                            </a>
                        </li>
                    </ul>
                </li>
            @endrole
        </ul>
    </div>
</aside>