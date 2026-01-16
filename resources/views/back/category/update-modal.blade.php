{{-- Looping semua kategori untuk generate modal update --}}
@foreach ($categories as $item)
    {{-- Modal Update Category --}}
    <div class="modal fade" id="modalUpdate{{ $item->id }}" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
        aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">

                {{-- Header Modal --}}
                <div class="modal-header bg-success text-white">
                    <h1 class="modal-title fs-5" id="staticBackdropLabel">Update Categories</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                {{-- Body Modal --}}
                <div class="modal-body">
                    {{-- Form Update Category --}}
                    <form action="{{ url('categories/'.$item->id) }}" method="post">
                        @method('PUT') {{-- Spoof method PUT --}}
                        @csrf {{-- Proteksi CSRF --}}

                        {{-- Input Nama Category --}}
                        <div class="mb-3">
                            <label for="name">Name</label>
                            <input type="text" 
                                   name="name" 
                                   id="name" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   value="{{ old('name', $item->name) }}">

                            {{-- Menampilkan error validasi field name --}}
                            @error('name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Footer Modal: Tombol aksi --}}
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-success">Save</button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
@endforeach
