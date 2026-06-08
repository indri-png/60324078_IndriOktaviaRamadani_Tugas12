<div class="card mb-3">
    <div class="card-body">
        <div class="form-check mb-2">
            <input class="form-check-input"
                type="checkbox"
                name="buku_ids[]"
                value="{{ $buku->id }}">
        </div>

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

               {{-- Delete Button dengan SweetAlert --}}
               <form action="{{ route('buku.destroy', $buku->id) }}" 
               method="POST" 
               class="d-inline delete-form">
               @csrf
               @method('DELETE')
               <button type="button" class="btn btn-sm btn-danger w-100 btn-delete" 
               data-judul="{{ $buku->judul }}">
               <i class="bi bi-trash"></i> Hapus
            </button>
        </form>

        @push('scripts')
        <script>
        // SweetAlert confirmation untuk delete
        document.querySelectorAll('.btn-delete').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const form = this.closest('form');
                const judul = this.getAttribute('data-judul');
                
                Swal.fire({
                    title: 'Konfirmasi Hapus',
                    text: `Apakah Anda yakin ingin menghapus buku "${judul}"?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
</script>
@endpush
        </div>
    </div>
@endif
</div>
</div>