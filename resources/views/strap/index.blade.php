<x-app>

    <x-slot:title>
        {{ $title }}
    </x-slot:title>

    @if (session('success'))
        <div class="alert alert-success my-3" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <a class="btn btn-primary my-3 py-2" href="{{ route('strap.create') }}">Tambah Data Strap</a>
    <table id="tabel-strap"class="table table-bordered border-dark table-hover">
        <thead>
            <tr>
                <th>No</th>
                <th>Supplier</th>
                <th>Name</th>
                <th>Material</th>
                <th>Color</th>
                <th>Width (mm)</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Description</th>
                <th>Aksi</th>
            </tr>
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

                    <td>
                        <div class="d-inline text-nowrap">
                            <a class="btn btn-info btn-sm" href="{{ route('strap.show', $strap->id) }}">Show</a>

                            <a class="btn btn-warning btn-sm" href="{{ route('strap.edit', $strap->id) }}">Edit</a>

                            <form action="{{ route('strap.destroy', $strap->id) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Hapus strap ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    @push('scripts')
        <script>
            $(document).ready(function() {
                $('#tabel-strap').DataTable({
                    columnDefs: [{
                        orderable: false,
                        searchable: false,
                        targets: -1
                    }]
                });
            });
        </script>
    @endpush
</x-app>
