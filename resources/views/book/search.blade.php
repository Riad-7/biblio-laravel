<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('messages.search.page_title') }}
        </h2>
    </x-slot>

    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-extrabold text-gray-900">{{ __('messages.search.headline') }}</h2>
        </div>

        <livewire:book-search />
    </div>
</x-app-layout>
