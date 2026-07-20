<x-layouts.admin title="Добавить книгу">
    <x-page-title title="Добавить книгу" />
    <form method="POST" action="{{ route('admin.books.store') }}" enctype="multipart/form-data">
        @csrf
        @include('admin.books._form')
    </form>
</x-layouts.admin>
