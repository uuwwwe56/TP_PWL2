<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            List Bookshelf
        </h2>
    </x-slot>

    <div class="py-12">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <div class="flex justify-end mb-4">
                    <a href="{{ route('bookshelf.create') }}"
                        class="bg-gray-800 text-white px-4 py-2 rounded">
                        Add Bookshelf
                    </a>
                </div>

                <table class="w-full border">

                    <thead class="bg-gray-200">
                        <tr>
                            <th class="p-3">No</th>
                            <th class="p-3">Code</th>
                            <th class="p-3">Name</th>
                            <th class="p-3">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($bookshelves as $bookshelf)
                            <tr class="text-center border-b">

                                <td class="p-3">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="p-3">
                                    {{ $bookshelf->code }}
                                </td>

                                <td class="p-3">
                                    {{ $bookshelf->name }}
                                </td>

                                <td class="p-3">

                                    <div class="flex justify-center gap-2">

                                        <a href="{{ route('bookshelf.edit', $bookshelf->id) }}"
                                            class="bg-gray-800 text-white px-3 py-2 rounded">
                                            Edit
                                        </a>

                                        <a href="{{ route('bookshelf.show', $bookshelf->id) }}"
                                            class="bg-blue-600 text-white px-3 py-2 rounded">
                                            Detail
                                        </a>

                                        <form action="{{ route('bookshelf.destroy', $bookshelf->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin hapus data?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="bg-red-600 text-white px-3 py-2 rounded">
                                                Delete
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>
                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</x-app-layout>