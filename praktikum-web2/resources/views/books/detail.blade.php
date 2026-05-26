<x-app-layout>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <h1 class="text-3xl font-bold mb-6">
                    Detail Buku
                </h1>

                <div class="flex gap-8">

                    {{-- Cover --}}
                    <div>
                        <img src="{{ asset('storage/cover_buku/' . $book->cover) }}"
                             alt="cover"
                             width="250">
                    </div>

                    {{-- Detail --}}
                    <div class="space-y-3">

                        <p>
                            <strong>Title :</strong>
                            {{ $book->title }}
                        </p>

                        <p>
                            <strong>Author :</strong>
                            {{ $book->author }}
                        </p>

                        <p>
                            <strong>Year :</strong>
                            {{ $book->year }}
                        </p>

                        <p>
                            <strong>Publisher :</strong>
                            {{ $book->publisher }}
                        </p>

                        <p>
                            <strong>City :</strong>
                            {{ $book->city }}
                        </p>

                        <p>
                            <strong>Bookshelf :</strong>
                            {{ $book->bookshelf->name }}
                        </p>
<p></p>
                        <a href="{{ route('book.index') }}"
                           class="bg-gray-800  text-white px-4 py-2 rounded">
                            Back
                        </a>

                    </div>

                </div>

            </div>

        </div>
    </div>

</x-app-layout>