{{-- ===================================================== --}}
{{-- MODAL UPDATE USER --}}
{{-- Looping untuk setiap user --}}
{{-- ===================================================== --}}
@foreach ($users as $item)
    <div class="modal fade" id="modalUpdate{{ $item->id }}" data-bs-backdrop="static" data-bs-keyboard="false"
        tabindex="-1" aria-labelledby="modalUpdateLabel{{ $item->id }}" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">

                {{-- Header modal --}}
                <div class="modal-header bg-success text-white">
                    <h1 class="modal-title fs-5" id="modalUpdateLabel{{ $item->id }}">Update User</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                {{-- Body modal --}}
                <div class="modal-body">
                    <form action="{{ url('users/' . $item->id) }}" method="POST">
                        @method('PUT')
                        @csrf

                        {{-- Input Name --}}
                        <div class="mb-3">
                            <label for="name{{ $item->id }}">Name</label>
                            <input type="text" name="name" id="name{{ $item->id }}"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $item->name) }}">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Input Email --}}
                        <div class="mb-3">
                            <label for="email{{ $item->id }}">Email</label>
                            <input type="email" name="email" id="email{{ $item->id }}"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', $item->email) }}">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Input Password --}}
                        <div class="mb-3">
                            <label for="password{{ $item->id }}">
                                Password <small>(Kosongkan jika tidak diubah)</small>
                            </label>
                            <input type="password" name="password" id="password{{ $item->id }}"
                                class="form-control @error('password') is-invalid @enderror">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Input Confirm Password --}}
                        <div class="mb-3">
                            <label for="password_confirmation{{ $item->id }}">Confirm Password</label>
                            <input type="password" name="password_confirmation"
                                id="password_confirmation{{ $item->id }}"
                                class="form-control @error('password_confirmation') is-invalid @enderror">
                            @error('password_confirmation')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Footer modal --}}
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
