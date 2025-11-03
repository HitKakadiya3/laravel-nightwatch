<x-app-layout>
	<x-slot name="header">
		<h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
			{{ $post->title }}
		</h2>
	</x-slot>

	<div class="py-12">
		<div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
			<div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
				<div class="p-6 text-gray-900 dark:text-gray-100 space-y-4">
					<div class="text-sm text-gray-400">by {{ $post->user?->name }} • {{ $post->created_at->diffForHumans() }}</div>
					<div class="prose dark:prose-invert max-w-none">{!! nl2br(e($post->content)) !!}</div>
					<div>
						<a href="{{ route('posts.index') }}" class="text-indigo-600">Back</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</x-app-layout>


