<x-layouts.app>
    <div class="flex flex-row min-h-screen pb-16">
        <div class="w-full px-4 sm:px-6 lg:px-8 py-3 pb-8 mt-8">
            {{-- Grid Container --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($stats as $stat)
                    <x-module-cards 
                        :title="$stat['title']"
                        :description="$stat['description']"
                        :icon="$stat['icon']"
                        :link="$stat['link']"
                    />
                @endforeach
            </div>
        </div>
    </div>
</x-layouts.app>