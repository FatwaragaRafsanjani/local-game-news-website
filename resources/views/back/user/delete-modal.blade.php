{{-- ===================================================== --}}
{{-- MODAL DELETE USER --}}
{{-- Looping untuk setiap user --}}
{{-- ===================================================== --}}
@foreach ($users as $item)
    <div class="modal fade" id="modalDelete{{ $item->id }}" data-bs-backdrop="static" data-bs-keyboard="false"
        tabindex="-1" aria-labelledby="modalDeleteLabel{{ $item->id }}" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">

                {{-- Header modal --}}
                <div class="modal-header bg-danger text-white">
                    <h1 class="modal-title fs-5" id="modalDeleteLabel{{ $item->id }}">Delete User</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                {{-- Body modal --}}
                <div class="modal-body">
                    <form action="{{ url('users/' . $item->id) }}" method="POST">
                        @method('DELETE')
                        @csrf

                        {{-- Pesan konfirmasi --}}
                        <div class="mb-3">
                            <p>Are you sure want to delete user with name 
                                <strong><u>{{ $item->name }}</u></strong>?
                            </p>
                        </div>

                        {{-- Footer modal --}}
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
