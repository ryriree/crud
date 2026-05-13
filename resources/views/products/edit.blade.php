<x-app-layout>
    <x-slot name="header">
        <h2>Edit Produk</h2>
    </x-slot>

    <div class="container">
        <h1>Edit Produk</h1>

        <form method="POST" action="{{ route('products.update', $product->id) }}">
            @csrf
            @method('PUT')

            <div>
                <label>Nama Produk</label>
                <input type="text" name="name" value="{{ $product->name }}" required>
            </div>

            <br>

            <div>
                <label>Harga Produk</label>
                <input type="number" step="0.01" name="price" value="{{ $product->price }}" required>
            </div>

            <br>

            <div>
                <label>Deskripsi</label>
                <textarea name="description">{{ $product->description }}</textarea>
            </div>

            <br>

            <button type="submit">
                Update
            </button>
        </form>
    </div>
</x-app-layout>