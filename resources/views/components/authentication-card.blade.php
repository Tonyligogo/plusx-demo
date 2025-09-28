<div class="dark:bg-gray-900 relative grid h-dvh flex-col items-center justify-center px-8 sm:px-0 lg:grid-cols-2 lg:px-0">
    <div class="hidden h-full flex-col p-8 lg:flex">
        <div class='rounded-xl p-10 h-full flex flex-col justify-between bg-gradient-to-b from-primary to-secondary text-white'>
            <div class="space-y-2 text-white text-center">
                <p class="text-3xl 2xl:text-5xl font-bold">
                    Simplify your business.
                </p>
                <p class="text-3xl 2xl:text-5xl font-bold">
                    Streamline your sales.
                </p>
                <p class="text-lg 2xl:text-xl text-gray-200 md:max-w-3/4 md:mx-auto">
                    Manage transactions, track your finances, manage your people, and more. Grow your
                    business all from one platform
                </p>
            </div>
            <img
                src="{{ asset('images/login.svg') }}"
                alt="Image"
                class="w-full object-cover"
            />
        </div>
    </div>
    <div class="w-full lg:p-8">
        <div class="mx-auto flex w-full flex-col justify-center space-y-6 sm:w-[350px]">
            <a
                href='/'
                class="relative z-20 flex items-center justify-center lg:hidden"
            >
                <img
                    src="{{ asset('images/logo-blue.svg') }}"
                    alt="Image"
                    class="w-36 object-cover"
                />
            </a>
            <div class="flex flex-col gap-2 items-center text-center">
                <h1 class="text-xl font-medium dark:text-white">Create Account</h1>
                <p class="text-sm text-balance text-muted-foreground dark:text-white">
                    Simplify your business with PlusxOs
                </p>
            </div>
            {{ $slot }}
        </div>
    </div>
</div>


