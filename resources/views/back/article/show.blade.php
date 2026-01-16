@extends('back.layout.template') 
{{-- extend layout backend utama --}}

@section('title', 'Detail Articles - Admin') 
{{-- set judul halaman --}}

@section('body')
    {{-- konten body halaman detail artikel --}}

    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 mb-3">
        {{-- header halaman --}}
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Detail Articles</h1>
        </div>

        <div class="mt-3 table-responsive">
            {{-- tabel detail artikel --}}
            <table class="table table-striped table-bordered">
                <tr>
                    <th width="200px">Title</th>
                    <td>{{ $article->title }}</td>
                </tr>
                <tr>
                    <th>Category</th>
                    {{-- akses relasi Category di model Article --}}
                    <td>{{ $article->Category->name }}</td>
                </tr>
                <tr>
                    <th>Description</th>
                    <td>
                        <div class="desc-box">
                            {{-- pakai {!! !!} supaya HTML dari CKEditor tampil sesuai format --}}
                            {!! $article->desc !!}
                        </div>
                    </td>
                </tr>
                <tr>
                    <th>Image</th>
                    <td>
                        {{-- klik gambar untuk lihat ukuran asli --}}
                        <a href="{{ asset('storage/back/' . $article->img) }}" target="_blank" rel="noopener noreferrer">
                            <img src="{{ asset('storage/back/' . $article->img) }}" alt="" width="20%">
                        </a>
                    </td>
                </tr>
                <tr>
                    <th>Views</th>
                    <td>{{ $article->views }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    {{-- tampilkan badge sesuai status --}}
                    @if ($article->status == 1)
                        <td><span class="badge bg-success">Publish</span></td>
                    @else
                        <td><span class="badge bg-danger">Private</span></td>
                    @endif
                </tr>
                <tr>
                    <th>Publish date</th>
                    <td>{{ $article->publish_date }}</td>
                </tr>
                <tr>
                    <th>Writer</th>
                    {{-- akses relasi User di model Article --}}
                    <td>{{ $article->User->name }}</td>
                </tr>
            </table>

            {{-- tombol kembali ke daftar artikel --}}
            <div class="float-end mb-3">
                <a href="{{ url('article') }}" class="btn btn-secondary">Back</a>
            </div>
        </div>
    </main>
@endsection
