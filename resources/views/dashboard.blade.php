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
					<div class="mb-2">{{ __("You're logged in!") }}</div>
					<div class="mb-4 text-sm text-gray-400">Role: {{ auth()->user()->role }}</div>
					<div class="space-y-2">
						<a href="{{ route('posts.index') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded">Manage Posts</a>
						@if(auth()->user()->isAdmin())
							<div class="text-sm text-gray-400">Admin shortcuts</div>
							<div class="space-x-2">
								<a href="{{ route('posts.create') }}" class="underline">Create Post</a>
							</div>
						@else
							<div class="text-sm text-gray-400">Browse latest posts</div>
						@endif
					</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
