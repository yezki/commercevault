@props(['title'])

<header
    class="flex sticky top-0 z-20 dark:bg-neutral-900 bg-neutral-100 border-b border-neutral-200 dark:border-neutral-800"
>
    <nav
        class="w-full mx-auto flex items-center justify-between px-8 py-3 text-base-100"
        aria-label="global"
    >
        <span class="font-semibold">{{ $title }}</span>

        <div
            class="flex gap-4 items-center"
        >
            <x-ui.theme-switcher variant="dropdown"/>
            <x-ui.separator
                class="hidden lg:inline my-2"
                vertical
            />

            @auth
                <x-user-dropdown />
            @endauth

            <x-ui.button
                type="button"
                variant="ghost"
                class="lg:hidden inline-flex h-8 w-8 items-center justify-center rounded-field text-sm font-medium"
                x-on:click="open = true"
            >
                <span class="sr-only">Open main menu</span>
                <svg
                    class="h-6 w-6"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke-width="1.5"
                    stroke="currentColor"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M3.75 6.75h16.5M3.75 12h16.5M12 17.25h8.25"
                    />
                </svg>
            </x-ui.button>
        </div>
    </nav>
</header>
