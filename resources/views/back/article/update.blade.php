@extends('back.layout.template') 
{{-- extend layout backend utama --}}

@section('title', 'Update Articles - Admin') 
{{-- set judul halaman --}}

@section('body')
    {{-- body --}}

    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 mb-3">
        {{-- header halaman --}}
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Update Articles</h1>
        </div>

        <div class="mt-3">

            {{-- tampilkan error validasi --}}
            @if ($errors->any())
                <div class="my-3">
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            {{-- form update artikel --}}
            <form action="{{ url('/article/'.$article->id) }}" method="post" enctype="multipart/form-data">
                @method('PUT') {{-- method spoofing karena form HTML tidak support PUT --}}
                @csrf
                
                {{-- simpan nama gambar lama, agar jika user tidak upload gambar baru tetap dipakai --}}
                <input type="hidden" name="oldImg" value="{{ $article->img }}">

                <div class="row">
                    {{-- input title --}}
                    <div class="col-6">
                        <div class="mb-3">
                            <label for="title">Title</label>
                            <input type="text" name="title" id="title" class="form-control"
                                value="{{ old('title', $article->title) }}">
                        </div>
                    </div>

                    {{-- select category --}}
                    <div class="col-6">
                        <div class="mb-3">
                            <label for="category_id">Category</label>
                            <select name="category_id" id="category_id" class="form-control">
                                @foreach ($categories as $item)
                                    @if ($item->id == $article->category_id)
                                        <option value="{{ $item->id }}" selected>{{ $item->name }}</option>
                                    @else
                                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                {{-- textarea deskripsi pakai CKEditor --}}
                <div class="mb-3">
                    <label for="desc">Description</label>
                    <textarea name="desc" id="editor" cols="30" rows="10" class="form-control">{{ old('desc', $article->desc) }}</textarea>
                </div>

                {{-- upload image baru --}}
                <div class="mb-3">
                    <label for="img">Image (Max 2MB)</label>
                    <input type="file" name="img" id="img" class="form-control">

                    {{-- tampilkan gambar lama --}}
                     <div class="mb-1">
                        <small>Gambar Lama</small><br>
                        <img src="{{ asset('storage/back/'.$article->img) }}" class="img-thumbnail img-preview" width="100px">
                    </div>
                </div>

                <div class="row">
                    {{-- status publish/private --}}
                    <div class="col-6">
                        <div class="mb-3">
                            <label for="status">Status</label>
                            <select name="status" id="status" class="form-control">
                                <option value="" hidden>-- Choose --</option>
                                <option value="1" {{ $article->status == 1 ? 'selected' : null }}>Publish</option>
                                <option value="0" {{ $article->status == 0 ? 'selected' : null }}>Private</option>
                            </select>
                        </div>
                    </div>

                    {{-- tanggal publish --}}
                    <div class="col-6">
                        <div class="mb-3">
                            <label for="publish_date">Publish Date</label>
                            <input type="date" name="publish_date" id="publish_date" class="form-control"
                            value="{{ old('publish_date', $article->publish_date) }}">
                        </div>
                    </div>
                </div>

                {{-- tombol submit --}}
                <div class="float-end mb-3">
                    <button type="submit" class="btn btn-success">Save</button>
                </div>
            </form>

        </div>
    </main>
@endsection

@push('js')
    {{-- jquery --}}
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>

    {{-- CKEditor --}}
    <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>

    <script>
        // konfigurasi CKEditor + file manager
        var options = {
            filebrowserImageBrowseUrl: '/laravel-filemanager?type=Images',
            filebrowserImageUploadUrl: '/laravel-filemanager/upload?type=Images&_token=',
            filebrowserBrowseUrl: '/laravel-filemanager?type=Files',
            filebrowserBrowseUrl: '/laravel-filemanager/upload?type=Files&_token=',
            clipboard_handleImages: false
        }
    </script>

    <script>
        // aktifkan CKEditor
        CKEDITOR.replace('editor', options);

        // preview gambar baru
        $("#img").change(function() {
            previewImage(this);
        });

        function previewImage(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('.img-preview').attr('src', e.target.result);
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
@endpush
