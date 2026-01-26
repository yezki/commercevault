<aside
    aria-modal="true">
    <div class="fixed inset-y-0 right-0 lg:left-0 z-50 w-full lg:w-64 lg:h-full overflow-y-auto lg:border-r lg:border-neutral-200/50 lg:dark:border-neutral-700/50 bg-neutral-100 dark:bg-neutral-900 sm:max-w-sm lg:translate-none transition lg:transition-none" :class="open ? 'translate-none' : 'translate-x-full'">
        <div class="flex items-center justify-between px-6 py-3">
            <div class="flex items-center gap-x-2">
                <x-app.logo />
                <span class="font-semibold">CommerceVault</span>
            </div>

            <x-ui.button
                type="button"
                variant="ghost"
                click="open = false"
                class="lg:hidden inline-flex h-8 w-8 items-center justify-center rounded-field text-sm font-medium"
            >
                <span class="sr-only">Close menu</span>
                <svg class="h-6 w-6"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke-width="1.5"
                     stroke="currentColor">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M6 18L18 6M6 6l12 12" />
                </svg>
            </x-ui.button>
        </div>

        <nav class="flex flex-col gap-y-1 mx-2">
            <a href="/" class="{{ request()->is('/') ? 'sidebar-active-link' : 'sidebar-link' }}">
                <x-ui.icon name="squares-2x2" variant="outline" />
                Dashboard
            </a>
            <a href="/settings/account" class="{{ request()->is('settings/account') ? 'sidebar-active-link' : 'sidebar-link' }}">
                <x-ui.icon name="cog-6-tooth" variant="outline" />
                Account Settings
            </a>
        </nav>
    </div>
</aside>
