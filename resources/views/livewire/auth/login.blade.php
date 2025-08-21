<div class="flex flex-col items-center justify-center px-6 py-8 mx-auto lg:py-0 md:h-screen">
    <a href="javascript:void(0)" class="flex items-center gap-2 mb-6 text-2xl font-semibold text-gray-900 dark:text-white" >
        <div class="flex items-center justify-center w-8 h-8 rounded-full bg-blue-600">
            <x-icon name="heart" class="w-6 h-6 text-white" />
        </div>
        Clinic & Homecare
    </a>
    <div class="w-full bg-white rounded-lg shadow-lg dark:border md:mt-0 sm:max-w-md xl:p-0 dark:bg-gray-800 dark:border-gray-700">
        <div class="p-6 space-y-4 md:space-y-6 sm:p-8">
            <h1 class="text-xl font-bold leading-tight tracking-tight text-gray-900 md:text-2xl dark:text-white" >
                Masuk kedalam Akun
            </h1>
            <form class="space-y-4" wire:submit="login">
                <div>
                    <x-input 
                        id="email" name="email" 
                        type="email" autocomplete="off" 
                        label="E-Mail" placeholder="your.account@gmail.com"
                        leadingIcon="envelope"
                        wire:model.live="email"
                    />
                </div>
                <div>
                    <x-input 
                        id="password" name="password"
                        type="password" label="Password"
                        placeholder="your secret password"
                        leadingIcon="lock"
                        wire:model.live="password"
                    />
                </div>
                <div class="flex items-center justify-between" >
                    <x-checkbox id="remember" name="remember" label="Remember me" wire:model="remember" />
                </div>
                <div class="flex flex-col">
                    <x-button type="submit" >Masuk</x-button>
                </div>
                <x-spacer note="belum punya akun ?" />
                <div class="flex flex-col" >
                    <x-button :href="route('register')" >
                        Daftar
                    </x-button>
                </div>
            </form>
        </div>
    </div>
</div>