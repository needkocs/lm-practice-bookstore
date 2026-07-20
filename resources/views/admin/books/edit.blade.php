<x-layouts.admin title="Редактировать книгу">
    <x-page-title title="Редактировать книгу" />
    <form method="POST" action="{{ route('admin.books.update', $book) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        @include('admin.books._form', ['book' => $book])
    </form>
</x-layouts.admin>
