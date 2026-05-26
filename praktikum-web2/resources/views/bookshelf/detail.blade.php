<x-app-layout>

    <x-slot name="header">
        Detail Bookshelf
    </x-slot>

    <div class="py-12">

        <div class="max-w-3xl mx-auto">

            <div class="bg-white p-6 rounded shadow">

                <p class="mb-3">
                    <strong>Code :</strong>
                    {{ $bookshelf->code }}
                </p>

                <p class="mb-3">
                    <strong>Name :</strong>
                    {{ $bookshelf->name }}
                </p>

                <p class="mb-3">
                    <strong>Total Books :</strong>
                    {{ $bookshelf->books->count() }}
                </p>

                <a href="{{ route('bookshelf.index') }}"
                    class="bg-gray-800 text-white px-4 py-2 rounded">
                    Back
                </a>

            </div>

        </div>

    </div>

</x-app-layout>