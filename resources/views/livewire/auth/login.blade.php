<div class="mx-auto flex min-h-screen w-full items-center justify-center bg-[F5EEDD] text-black">
    <!-- component -->
    <x-form wire:submit="login">
        <div class="flex w-[30rem] flex-col space-y-10">
            <div class="text-center text-4xl font-medium ">Log In</div>

            <x-input label="Email" inline wire:model="email"/>

            <x-password label="Password" wire:model="password" right inline/>

            <x-button label="Login" class="btn-block btn-primary" type="submit" spinner="login/>

            <a href="#"
                class="transform text-center font-semibold text-gray-500 duration-300 hover:text-gray-300">FORGOT
                PASSWORD?</a>
        </div>
    </x-form>
</div>
