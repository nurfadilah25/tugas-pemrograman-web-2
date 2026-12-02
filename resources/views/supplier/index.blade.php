<x-app>

    <x-slot:title>
        {{ $title }}
    </x-slot:title>

    @if (session('success'))
        <div class="alert alert-success my-3" role="alert">
            {{ session('success') }}
        </div>
    @endif

    <a class="btn btn-primary my-3 py-2" href="{{ route('supplier.create') }}">Tambah Data Supplier</a>
    <table id="tabel-supplier" class="table table-bordered border-dark table-hover">
        <thead>
            <tr>
                <th>No</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>City</th>
                <th>Address</th>
                <th>Jumlah Strap</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($suppliers as $supplier)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $supplier->name }}</td>
                    <td>{{ $supplier->email }}</td>
                    <td>{{ $supplier->phone }}</td>
                    <td>{{ $supplier->city }}</td>
                    <td>{{ $supplier->address }}</td>
                    <td>{{ $supplier->straps_count }}</td>
                    <td>
                        <div class="d-inline text-nowrap">
                            <a class="btn btn-info btn-sm" href="{{ route('supplier.show', $supplier->id) }}">Show</a>
                            <a class="btn btn-warning btn-sm"
                                href="{{ route('supplier.edit', $supplier->id) }}">Edit</a>

                            <form action="{{ route('supplier.destroy', $supplier->id) }}" method="POST"
                                class="d-inline"
                                onsubmit="return confirm('Hapus supplier ini? Semua strap miliknya juga akan terhapus.')">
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
                $('#tabel-supplier').DataTable({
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
