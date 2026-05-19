<div>
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">

        <!-- Left content (Filters) -->
        <aside class="col-span-1">
            <div class="bg-white p-6 rounded-lg border border-gray-200 shadow-md space-y-8">
                <h4 class="text-xl font-semibold text-gray-800 border-b border-gray-200 pb-4">
                    {{ __('messages.search.filter_heading') }}
                </h4>

                <div>
                    <h5 class="font-semibold text-gray-800 mb-3">{{ __('messages.search.search_label') ?? 'Rechercher' }}</h5>
                    <input type="text" wire:model.live.debounce.300ms="search" 
                        placeholder="{{ __('messages.home.search_placeholder') }}"
                        class="w-full bg-gray-50 border border-gray-300 rounded-md text-gray-800 focus:ring-blue-500 focus:border-blue-500 text-sm p-2.5">
                </div>

                <div>
                    <h5 class="font-semibold text-gray-800 mb-3">{{ __('messages.search.categories') }}</h5>
                    <select wire:model.live="category"
                        class="w-full bg-gray-50 border border-gray-300 rounded-md text-gray-800 focus:ring-blue-500 focus:border-blue-500 text-sm p-2.5">
                        <option value="">{{ __('messages.search.all') }}</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat }}">{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <h5 class="font-semibold text-gray-800 mb-3">{{ __('messages.search.type') }}</h5>
                    <div class="space-y-2">
                        <label class="flex items-center text-gray-600">
                            <input type="checkbox" wire:model.live="types" value="Texte"
                                class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <span class="ml-2">Texte</span>
                        </label>
                        <label class="flex items-center text-gray-600">
                            <input type="checkbox" wire:model.live="types" value="Audible"
                                class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <span class="ml-2">Audible</span>
                        </label>
                    </div>
                </div>

                <div>
                    <h5 class="font-semibold text-gray-800 mb-3">{{ __('messages.search.tags') }}</h5>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($allTags as $tag)
                            <label class="cursor-pointer">
                                <input type="checkbox" wire:model.live="tags" value="{{ $tag }}"
                                    class="peer sr-only">
                                <span class="inline-flex items-center rounded-full border border-gray-300 px-3 py-1 text-xs font-medium text-gray-600 transition peer-checked:border-blue-600 peer-checked:bg-blue-50 peer-checked:text-blue-700 hover:border-blue-400">
                                    {{ $tag }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="pt-4">
                    <button wire:click="resetFilters"
                        class="w-full inline-block text-center px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">
                        {{ __('messages.search.reset_filters') }}
                    </button>
                </div>
            </div>
        </aside>

        <!-- Right content (Book List) -->
        <div class="col-span-1 lg:col-span-3">
            <div class="flex items-center justify-between mb-6 bg-white p-4 rounded-lg border border-gray-200 shadow-sm">
                <span class="text-gray-600">
                    {{ trans_choice('messages.search.books_found', $books->total(), ['count' => $books->total()]) }}
                </span>
                <div class="flex items-center">
                    <span class="text-gray-600 mr-2">{{ __('messages.search.sort_by') }}</span>
                    <select wire:model.live="sort"
                        class="bg-gray-50 border border-gray-300 rounded-md text-gray-800 focus:ring-blue-500 focus:border-blue-500 text-sm p-2">
                        <option value="">{{ __('messages.search.sort.recent') }}</option>
                        <option value="date">{{ __('messages.search.sort.date') }}</option>
                        <option value="price">{{ __('messages.search.sort.price') }}</option>
                        <option value="titre">{{ __('messages.search.sort.title') }}</option>
                    </select>
                </div>
            </div>

            <div wire:loading.class="opacity-50" class="transition-opacity">
                @if ($books->count() > 0)
                    <div class="space-y-6">
                        @foreach ($books as $book)
                            <div class="bg-white rounded-lg p-4 flex items-center justify-between border border-gray-200 shadow-sm hover:shadow-lg transition">
                                <div class="flex items-center">
                                    <img src="{{ asset('covers/' . $book->cover) }}" alt="{{ $book->designation }}"
                                        class="w-20 h-28 object-cover rounded-md mr-4"
                                        onerror="this.src='{{ asset('covers/default-book.png') }}'">
                                    <div>
                                        <a href="{{ route('book.show', $book->id) }}"
                                            class="text-lg font-semibold text-gray-900 hover:text-blue-600">
                                            {{ $book->designation }}
                                        </a>
                                        <ul class="flex flex-wrap gap-x-4 gap-y-2 text-sm text-gray-500 mt-1">
                                            <li>{{ $book->categorie }}</li>
                                            <li>{{ __('messages.search.by_author', ['author' => $book->auteur]) }}</li>
                                        </ul>
                                        @if ($book->tags)
                                            <div class="flex flex-wrap gap-2 mt-3">
                                                @foreach (array_filter(array_map('trim', explode(',', $book->tags))) as $tag)
                                                    <span class="rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-600">
                                                        {{ $tag }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="text-right">
                                    <a href="{{ route('book.show', $book->id) }}" class="text-blue-600 hover:underline">
                                        {{ __('messages.search.details') }}
                                    </a>
                                    <span class="block text-lg font-semibold text-gray-900 mt-1">{{ $book->prix }} DH</span>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-12">
                        {{ $books->links() }}
                    </div>
                @else
                    <div class="bg-white rounded-lg p-8 text-center border border-gray-200 shadow-sm">
                        <p class="text-gray-600 text-lg">{{ __('messages.search.no_results') }}</p>
                        <button wire:click="resetFilters"
                            class="mt-4 inline-block px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                            {{ __('messages.search.reset_search') }}
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
