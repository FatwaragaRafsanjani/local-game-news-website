{{-- Looping semua kategori untuk generate modal delete --}}
@foreach ($categories as $item)
    {{-- Modal Delete Category --}}
    <div class="modal fade" id="modalDelete{{ $item->id }}" data-bs-backdrop="static" data-bs-keyboard="false"
        tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">

                {{-- Header Modal --}}
                <div class="modal-header bg-danger text-white">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Delete Categories</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                {{-- Body Modal --}}
                <div class="modal-body">
                    {{-- Form Delete Category --}}
                    <form action="{{ url('categories/' . $item->id) }}" method="post">
                        @method('DELETE') {{-- Spoof method delete --}}
                        @csrf {{-- Proteksi CSRF --}}

                        {{-- Pesan konfirmasi hapus --}}
                        <div class="mb-3">
                            <p>Are you sure want to delete <u>{{ $item->name }}?</u></p>
                        </div>

                        {{-- Footer Modal: Tombol aksi --}}
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
@endforeach
