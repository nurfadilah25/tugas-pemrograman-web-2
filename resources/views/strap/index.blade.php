<x-app>

    <x-slot:title>
        {{ $title }}
    </x-slot:title>

    <a class="btn btn-primary my-3 py-2" href="{{ route('strap.create') }}">Tambah Data Strap</a>
    <table class="table table-bordered border-dark table-hover">
        <thead>
            <th>No</th>
            <th>Supplier</th>
            <th>Name</th>
            <th>Material</th>
            <th>Color</th>
            <th>Width (mm)</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Description</th>
        </thead>
        <tbody>
            @foreach ($straps as $strap)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $strap->supplier->name }}</td>
                    <td>{{ $strap->name }}</td>
                    <td>{{ $strap->material }}</td>
                    <td>{{ $strap->color }}</td>
                    <td>{{ $strap->width }}</td>
                    <td>{{ $strap->price }}</td>
                    <td>{{ $strap->stock }}</td>
                    <td>{{ $strap->description }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</x-app>
