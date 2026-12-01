<x-app>

    <x-slot:title>
        {{ $title }}
    </x-slot:title>

    <a class="btn btn-primary my-3 py-2" href="{{ route('supplier.index') }}">Kembali</a>

    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Detail Supplier</h5>
            <p class="card-text"><strong>Name:</strong> {{ $supplier->name }}</p>
            <p class="card-text"><strong>Email:</strong> {{ $supplier->email }}</p>
            <p class="card-text"><strong>Phone:</strong> {{ $supplier->phone }}</p>
            <p class="card-text"><strong>City:</strong> {{ $supplier->city }}</p>
            <p class="card-text"><strong>Address:</strong> {{ $supplier->address }}</p>
        </div>
    </div>
</x-app>
