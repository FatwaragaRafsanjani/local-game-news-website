{{-- ===================================================== --}}
{{-- MODAL UNAPPROVE USER --}}
{{-- Looping untuk setiap user --}}
{{-- ===================================================== --}}
@foreach ($users as $item)
    <div class="modal fade" id="modalUnapprove{{ $item->id }}" tabindex="-1"
        aria-labelledby="modalUnapproveLabel{{ $item->id }}" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">

                {{-- Header modal --}}
                <div class="modal-header bg-warning">
                    <h5 class="modal-title" id="modalUnapproveLabel{{ $item->id }}">Non-Approve User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                {{-- Body modal --}}
                <div class="modal-body">
                    Apakah Anda yakin ingin menonaktifkan approval untuk akun 
                    <strong>{{ $item->name }}</strong>?
                </div>

                {{-- Footer modal --}}
                <div class="modal-footer">
                    <form action="{{ route('users.unapprove', $item->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-warning">Non-Approve</button>
                    </form>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>

            </div>
        </div>
    </div>
@endforeach
