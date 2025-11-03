<x-app-layout>
	<x-slot name="header">
		<h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
			{{ __('Posts') }}
		</h2>
	</x-slot>

	<div class="py-12">
		<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
			<div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
				<div class="p-6 text-gray-900 dark:text-gray-100">
					@if (session('status'))
						<div class="mb-4 text-green-600">{{ session('status') }}</div>
					@endif
					<div class="mb-4">
						<a href="{{ route('posts.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded">New Post</a>
					</div>
					<table class="min-w-full divide-y divide-gray-200">
						<thead>
							<tr>
								<th class="px-3 py-2 text-left">Title</th>
								<th class="px-3 py-2 text-left">Author</th>
								<th class="px-3 py-2 text-left">Actions</th>
							</tr>
						</thead>
						<tbody class="divide-y divide-gray-200">
							@foreach ($posts as $post)
								<tr>
									<td class="px-3 py-2"><a class="text-indigo-600" href="{{ route('posts.show', $post) }}">{{ $post->title }}</a></td>
									<td class="px-3 py-2">{{ $post->user?->name }}</td>
									<td class="px-3 py-2 space-x-2">
										<a class="text-blue-600" href="{{ route('posts.edit', $post) }}">Edit</a>
										<form action="{{ route('posts.destroy', $post) }}" method="POST" class="inline">
											@csrf
											@method('DELETE')
											<button type="submit" class="text-red-600" onclick="return confirm('Delete this post?')">Delete</button>
										</form>
									</td>
								</tr>
							@endforeach
						</tbody>
					</table>
					<div class="mt-4">{{ $posts->links() }}</div>
				</div>
			</div>
		</div>
	</div>
</x-app-layout>


