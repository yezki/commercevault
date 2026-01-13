<x-layouts.base>
    <x-slot:title>
        {{ $title }}
    </x-slot:title>

    <div class="h-full w-full flex justify-center items-center">
        <div class="absolute z-20 w-full p-4 mx-auto flex max-w-sm flex-col items-center justify-center md:min-h-[60vh]">
            <div>
                <x-app.logo />
            </div>
            {{ $slot }}
        </div>
    </div>
</x-layouts.base>
