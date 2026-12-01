<x-app>

    <x-slot:title>
        {{ $title }}
    </x-slot:title>

    <a class="btn btn-primary my-3 py-2" href="{{ route('strap.index') }}">Kembali</a>

    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Detail Strap</h5>
            <p class="card-text"><strong>Supplier:</strong>
                <a href="{{ route('supplier.show', $strap->supplier->id) }}">{{ $strap->supplier->name }}</a>
            </p>
            <p class="card-text"><strong>Name:</strong> {{ $strap->name }}</p>
            <p class="card-text"><strong>Material:</strong> {{ $strap->material }}</p>
            <p class="card-text"><strong>Color:</strong> {{ $strap->color }}</p>
            <p class="card-text"><strong>Width:</strong> {{ $strap->width }} mm</p>
            <p class="card-text"><strong>Price:</strong> {{ $strap->price }}</p>
            <p class="card-text"><strong>Stock:</strong> {{ $strap->stock }}</p>
            <p class="card-text"><strong>Description:</strong> {{ $strap->description }}</p>
        </div>
    </div>
</x-app>
