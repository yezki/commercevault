<x-slot:title>
    Dashboard
</x-slot:title>

<div class="flex justify-center items-center flex-1 py-12 px-8">
    <x-ui.modal
        id="create-store-modal"
        heading="Create Store"
        description="Let's start managing your e-commerce data."
    >
        <livewire:store.create-store />
    </x-ui.modal>

    <x-ui.card size="xl" class="mx-auto">
        <x-ui.heading class="flex items-center justify-between mb-4" level="h3" size="sm">
            <span>Getting Started</span>
        </x-ui.heading>
        <p class="text-sm">
            Your dashboard is empty because you haven't created any store yet. <br />
            Create a store to get started!

            <div class="flex justify-end">
                <x-ui.modal.trigger id="create-store-modal">
                    <x-ui.button size="sm">
                        Create store
                    </x-ui.button>
                </x-ui.modal.trigger>
            </div>
        </p>
    </x-ui.card>
</div>

@if (isset($test))
<div class="border flex-1 py-12 px-8">
    <div class="flex flex-col md:flex-row gap-6">
        <x-ui.card
            size="xl"
            class="mx-auto"
        >
            <x-ui.heading class="flex items-center justify-between mb-4" level="h3" size="sm">
                Welcome to Sheaf UI
                <x-ui.link href="https://sheafui.dev" openInNewTab>
                    <x-ui.icon name="arrow-up-right" class="text-gray-800 dark:text-white size-4" />
                </x-ui.link>
            </x-ui.heading>
            <x-ui.text>
                Powered by the TALL stack, our components offer speed, elegance,
                and accessibility for modern web development.
            </x-ui.text>
        </x-ui.card>

        <x-ui.card
            size="xl"
            class="mx-auto"
        >
            <x-ui.heading class="flex items-center justify-between mb-4" level="h3" size="sm">
                Start reading about SheafUI
                <x-ui.link href="https://sheafui.dev/docs/guides/overview" openInNewTab>
                    <x-ui.icon name="arrow-up-right" class="text-gray-800 dark:text-white size-4" />
                </x-ui.link>
            </x-ui.heading>
            <x-ui.text>
                Our comprehensive documentation is AI-powered, clear, and consistent. Discover our copy-paste philosophy, learn about component architecture, and explore integration patterns.
            </x-ui.text>
        </x-ui.card>
    </div>
</div>
@endif
