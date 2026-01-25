<x-slot:title>
    Login
</x-slot>

<div class="flex flex-col w-full">
    <div class="py-4">
        <h1 class="text-2xl text-center">Log in to your account</h1>
        <h2 class="my-2 text-sm opacity-75 text-center">
            Enter your email and password below to log in
        </h2>
    </div>

    @if ($errors->has('auth'))
    <x-ui.alerts type="error" class="mb-4">
        {{ $errors->first('auth') }}
    </x-ui.alerts>
    @endif

    <form
        wire:submit="login"
        class="mx-auto w-full max-w-md space-y-4"
    >
        <div class="space-y-4">
            <x-ui.field>
                <x-ui.label>Email Address</x-ui.label>
                <x-ui.input
                    wire:model="form.email"
                    placeholder="johndoe@mail.com"
                />
                <x-ui.error name="form.email" />
            </x-ui.field>

            <x-ui.field>
                <x-ui.label>Password</x-ui.label>
                <x-ui.input
                    wire:model="form.password"
                    type='password'
                    placeholder="******"
                    revealable
                />
                <x-ui.error name="form.password" />
            </x-ui.field>
        </div>

        <x-ui.button
            class="w-full"
            type="submit"
        >
            Log in
        </x-ui.button>

        <div class="w-full flex justify-center gap-x-1">
            <span class="text-sm">Don't have an account?</span>
            <x-ui.link
                variant="soft"
                href="{{ route('register') }}"
                class="text-sm hover:underline"
            >
                Register
            </x-ui.link>
        </div>
    </form>
</div>
