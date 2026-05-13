<x-app-layout>
    <x-slot name="header">
        <h2>Tambah Produk</h2>
    </x-slot>

    <div class="container">
        <h1>Tambah Produk</h1>

        <form method="POST" action="{{ route('products.store') }}">
            @csrf

            <div>
                <label>Nama Produk</label>
                <input type="text" name="name" required>
            </div>

            <br>

            <div>
                <label>Harga Produk</label>
                <input type="number" step="0.01" name="price" required>
            </div>

            <br>

            <div>
                <label>Deskripsi</label>
                <textarea name="description"></textarea>
            </div>

            <br>

            <button type="submit">
                Tambah
            </button>
        </form>
    </div>
</x-app-layout>