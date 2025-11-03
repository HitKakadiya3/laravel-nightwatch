<x-app-layout>
	<x-slot name="header">
		<h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
			{{ __('Create Post') }}
		</h2>
	</x-slot>

	<div class="py-12">
		<div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
			<div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
				<div class="p-6 text-gray-900 dark:text-gray-100">
					<form method="POST" action="{{ route('posts.store') }}" class="space-y-4">
						@csrf
						<div>
							<label class="block mb-1">Title</label>
							<input name="title" value="{{ old('title') }}" class="w-full border rounded px-3 py-2 text-black" />
							<x-input-error :messages="$errors->get('title')" class="mt-2" />
						</div>
						<div>
							<label class="block mb-1">Content</label>
							<textarea name="content" rows="6" class="w-full border rounded px-3 py-2 text-black">{{ old('content') }}</textarea>
							<x-input-error :messages="$errors->get('content')" class="mt-2" />
						</div>
						<x-primary-button>Save</x-primary-button>
						<a href="{{ route('posts.index') }}" class="ms-2">Cancel</a>
					</form>
				</div>
			</div>
		</div>
	</div>
</x-app-layout>


