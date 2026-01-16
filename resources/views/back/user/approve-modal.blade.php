{{-- ===================================================== --}}
{{-- MODAL APPROVE USER (Loop per User) --}}
{{-- ===================================================== --}}
@foreach ($users as $item)
    <div class="modal fade" id="modalApprove{{ $item->id }}" tabindex="-1"
        aria-labelledby="modalApproveLabel{{ $item->id }}" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">

                {{-- Header modal --}}
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="modalApproveLabel{{ $item->id }}">Approve User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                {{-- Body modal --}}
                <div class="modal-body">
                    Apakah Anda yakin ingin meng-approve akun <strong>{{ $item->name }}</strong>?
                </div>

                {{-- Footer modal --}}
                <div class="modal-footer">
                    {{-- Form untuk action approve --}}
                    <form action="{{ route('users.approve', $item->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-success">Approve</button>
                    </form>

                    {{-- Tombol batal --}}
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </div>

            </div>
        </div>
    </div>
@endforeach
