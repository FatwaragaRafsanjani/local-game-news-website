@extends('back.layout.template')

@section('title', 'Create Articles - Admin')

@section('body')
    {{-- Konten utama --}}
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 mb-3">
        {{-- Judul halaman --}}
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center 
            pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Create Articles</h1>
        </div>

        <div class="mt-3">

            {{-- Tampilkan error validasi (jika ada) --}}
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

            {{-- Form tambah artikel --}}
            <form action="{{ url('article') }}" method="post" enctype="multipart/form-data">
                @csrf

                {{-- Judul dan Kategori --}}
                <div class="row">
                    <div class="col-6">
                        <div class="mb-3">
                            <label for="title">Title</label>
                            <input type="text" name="title" id="title" class="form-control"
                                value="{{ old('title') }}">
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="mb-3">
                            <label for="category_id">Category</label>
                            <select name="category_id" id="category_id" class="form-control">
                                <option value="" hidden>-- Choose --</option>
                                @foreach ($categories as $item)
                                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                {{-- Deskripsi (pakai CKEditor) --}}
                <div class="mb-3">
                    <label for="desc">Description</label>
                    <textarea name="desc" id="editor" cols="30" rows="10" class="form-control"></textarea>
                </div>

                {{-- Upload gambar + preview --}}
                <div class="mb-3">
                    <label for="img">Image (Max 2MB)</label>
                    <input type="file" name="img" id="img" class="form-control">

                    <div class="mb-1">
                        <img src="" class="img-thumbnail img-preview" width="100px">
                    </div>
                </div>

                {{-- Status dan Tanggal Publish --}}
                <div class="row">
                    <div class="col-6">
                        <div class="mb-3">
                            <label for="status">Status</label>
                            <select name="status" id="status" class="form-control">
                                <option value="" hidden>-- Choose --</option>
                                <option value="1">Publish</option>
                                <option value="0">Private</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="mb-3">
                            <label for="publish_date">Publish Date</label>
                            <input type="date" name="publish_date" id="publish_date" class="form-control">
                        </div>
                    </div>
                </div>

                {{-- Tombol simpan --}}
                <div class="float-end">
                    <button type="submit" class="btn btn-success">Save</button>
                </div>
            </form>

        </div>
    </main>
@endsection

@push('js')
    {{-- Load JQuery dan CKEditor --}}
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>

    <script>
        // Konfigurasi CKEditor + Laravel File Manager
        var options = {
            filebrowserImageBrowseUrl: '/laravel-filemanager?type=Images',
            filebrowserImageUploadUrl: '/laravel-filemanager/upload?type=Images&_token=',
            filebrowserBrowseUrl: '/laravel-filemanager?type=Files',
            filebrowserBrowseUrl: '/laravel-filemanager/upload?type=Files&_token=',
            clipboard_handleImages: false
        }
    </script>

    <script>
        // Inisialisasi CKEditor
        CKEDITOR.replace('editor', options);

        // Preview gambar sebelum upload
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
