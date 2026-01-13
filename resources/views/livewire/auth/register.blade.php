<x-slot:title>
    Register
</x-slot>

<div class="flex flex-col w-full">
    <div class="py-4">
        <h1 class="text-2xl text-center">Register an account</h1>
        <h2 class="my-2 text-sm opacity-75 text-center">
            Enter your details below to register your account
        </h2>
    </div>

    <form
        wire:submit="register"
        class="mx-auto w-full max-w-md space-y-4"
    >
        <div class="space-y-4 gap-y-1">
            <x-ui.field >
                <x-ui.label>Name</x-ui.label>
                <x-ui.input
                    wire:model="form.name"
                    placeholder="John Doe"
                />
                <x-ui.error name="form.name" />
            </x-ui.field>

            <x-ui.field >
                <x-ui.label>Email Address</x-ui.label>
                <x-ui.input
                    wire:model="form.email"
                    type="email"
                    placeholder="johndoe@mail.com"
                />
                <x-ui.error name="form.email" />
            </x-ui.field>

            <x-ui.field >
                <x-ui.label>Password</x-ui.label>
                <x-ui.input
                    wire:model="form.password"
                    type="password"
                    placeholder="******"
                    revealable
                />
                <x-ui.error name="form.password" />
            </x-ui.field>

            <x-ui.field >
                <x-ui.label>Password Confirmation</x-ui.label>
                <x-ui.input
                    wire:model="form.password_confirmation"
                    type="password"
                    placeholder="******"
                    revealable
                />
                <x-ui.error name="form.password_confirmation" />
            </x-ui.field>
        </div>

        <x-ui.button
            class="w-full"
            type="submit"
        >
            Register
        </x-ui.button>

        <div class="w-full flex justify-center gap-x-1">
            <span class="text-sm">Already have an account?</span>
            <x-ui.link
                variant="soft"
                href="{{ route('login') }}"
                class="text-sm hover:underline"
            >
                Log in
            </x-ui.link>
        </div>
    </form>
</div>
