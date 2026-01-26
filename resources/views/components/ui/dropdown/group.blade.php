{{-- dropdown/group.blade.php --}}
@props(['label' => null])

<div {{ $attributes->merge(['class' => 'pt-1 contents']) }}>
    @if($label)
        <div class="py-1 px-3 text-xs text-start col-span-full font-medium text-neutral-500 dark:text-neutral-400 tracking-wide">
            {{ $label }}
        </div>
    @endif
    {{ $slot }}
</div>
