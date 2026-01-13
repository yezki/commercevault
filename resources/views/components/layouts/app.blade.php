<x-layouts.base>
    <x-slot:title>
        {{ $title }}
    </x-slot:title>

    <x-layouts.partials.nav />

    <div class="max-w-3xl mx-auto mt-30">
        {{ $slot }}
    </div>
</x-layouts.base>
