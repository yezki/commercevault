<x-layouts.auth>
    <x-slot:title>
        {{ $title }}
    </x-slot:title>

    <x-layouts.partials.header />

    {{ $slot }}

    <x-layouts.partials.footer />
</x-layouts.auth>
