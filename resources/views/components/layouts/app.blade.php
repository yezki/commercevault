<x-layouts.base>
    <x-slot:title>
        {{ $title }}
    </x-slot:title>

    <div class="flex h-full"
        x-data="{ open: false }"
        x-on:keydown.window.escape="open = false"
        >
        <x-layouts.partials.sidebar />
        <div class="flex-1 w-full lg:ml-64">
            <x-layouts.partials.menu title="{{ $title }}" />
            <div class="flex flex-1 py-12 px-8">
                {{ $slot }}
            </div>
        </div>
    </div>
</x-layouts.base>
