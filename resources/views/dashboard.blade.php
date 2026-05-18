<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="flex items-center gap-6">
                        <img 
                            src="{{ Auth::user()->profile_picture 
                                ? asset('storage/' . Auth::user()->profile_picture) 
                                : asset('images/default-avatar.svg') }}" 
                            alt="Profile Picture"
                            width="100"
                            height="100"
                            style="border-radius: 50%; object-fit: cover;"
                        >
                        <div>
                            <h3 class="text-lg font-semibold">{{ __("You're logged in!") }} {{ auth()->user()->name }}</h3>
                            <p class="mt-2">Email: {{ auth()->user()->email }}</p>
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Account created: {{ auth()->user()->created_at->format('F j, Y \a\t g:i A') }}</p>
                            @if(auth()->user()->gender)
                                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Gender: {{ ucfirst(auth()->user()->gender) }}</p>
                            @endif
                            @if(auth()->user()->age)
                                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Age: {{ auth()->user()->age }}</p>
                            @endif
                            @if(auth()->user()->height)
                                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Height: {{ auth()->user()->height }} cm</p>
                            @endif
                            @if(auth()->user()->weight)
                                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Weight: {{ auth()->user()->weight }} kg</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
