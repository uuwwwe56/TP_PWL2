<x-app-layout>

    <x-slot name="header">
        Edit Bookshelf
    </x-slot>

    <div class="py-12">

        <div class="max-w-3xl mx-auto">

            <div class="bg-white p-6 rounded shadow">

                <form action="{{ route('bookshelf.update', $bookshelf->id) }}"
                    method="POST">

                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label>Code</label>

                        <input type="text"
                            name="code"
                            value="{{ $bookshelf->code }}"
                            class="w-full border rounded">
                    </div>

                    <div class="mb-4">
                        <label>Name</label>

                        <input type="text"
                            name="name"
                            value="{{ $bookshelf->name }}"
                            class="w-full border rounded">
                    </div>

                    <button type="submit"
                        class="bg-gray-800 text-white px-4 py-2 rounded">
                        Update
                    </button>

                </form>

            </div>

        </div>

    </div>

</x-app-layout>