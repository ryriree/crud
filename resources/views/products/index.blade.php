<x-app-layout>
    <x-slot name="header">
        <h2>Daftar Produk</h2>
    </x-slot>

    <div class="container">
        <h1>Daftar Produk</h1>

        <a href="{{ route('products.create') }}">
            Tambah Produk
        </a>

        <table border="1" cellpadding="10">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Harga</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->price }}</td>
                        <td>{{ $product->description }}</td>

                        <td>
                            <a href="{{ route('products.edit', $product->id) }}">
                                Edit
                            </a>

                            <form action="{{ route('products.destroy', $product->id) }}" method="POST">
                                @csrf
                                @method('DELETE')

                                <button type="submit">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>