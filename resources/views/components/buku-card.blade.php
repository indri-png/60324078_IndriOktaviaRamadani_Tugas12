<div class="card mb-3">
    <div class="card-body">

        <div class="text-center mb-3">
            <i class="bi bi-book-fill text-primary" style="font-size: 4rem;"></i>
        </div>

        <div class="text-center mb-2">
            <span class="badge bg-primary">
                {{ $buku->kategori }}
            </span>
        </div>

        <h5 class="card-title text-center">
            {{ $buku->judul }}
        </h5>

        <p class="text-muted text-center">
            {{ $buku->pengarang }}
        </p>

        <p class="mb-1">
            <strong>Harga:</strong>
            {{ $buku->harga_format }}
        </p>

        <p class="mb-2">
            <strong>Stok:</strong>
            {{ $buku->stok }}
        </p>

        @if($buku->stok > 0)
            <span class="badge bg-success">
                Tersedia
            </span>
        @else
            <span class="badge bg-danger">
                Habis
            </span>
        @endif

        @if($showActions)
            <div class="mt-3 d-grid gap-2">

                <a href="{{ route('buku.show', $buku->id) }}"
                   class="btn btn-info text-white btn-sm">
                    Detail
                </a>

                <a href="{{ route('buku.edit', $buku->id) }}"
                   class="btn btn-warning btn-sm">
                    Edit
                </a>

            </div>
        @endif

    </div>
</div>