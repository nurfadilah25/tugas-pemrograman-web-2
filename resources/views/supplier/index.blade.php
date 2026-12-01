<x-app>

    <x-slot:title>
        {{ $title }}
    </x-slot:title>

    <table class="table table-bordered border-dark table-hover">
        <thead>
            <th>No</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>City</th>
            <th>Address</th>
            <th>Jumlah Strap</th>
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
                </tr>
            @endforeach
        </tbody>
    </table>

</x-app>
