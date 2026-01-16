@extends('back.layout.template')

@section('title', 'List Categories - Admin')

@section('body')
    {{-- Body konten halaman admin kategori --}}
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">

        {{-- Header halaman --}}
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Categories</h1>
        </div>

        <div class="mt-3">

            {{-- Tombol buka modal create category --}}
            <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#modalCreate">Created</button>

            {{-- Menampilkan error validasi (jika ada) --}}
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

            {{-- Menampilkan pesan sukses (jika ada) --}}
            @if (session('success'))
                <div class="my-3">
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            {{-- Tabel daftar kategori --}}
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Created At</th>
                        <th>Function</th>
                    </tr>
                </thead>

                <tbody>
                    {{-- Looping data kategori --}}
                    @foreach ($categories as $item)
                        <tr>
                            {{-- Nomor urut otomatis --}}
                            <td>{{ $loop->iteration }}</td>
                            {{-- Nama kategori --}}
                            <td>{{ $item->name }}</td>
                            {{-- Slug kategori --}}
                            <td>{{ $item->slug }}</td>
                            {{-- Waktu dibuat --}}
                            <td>{{ $item->created_at }}</td>
                            {{-- Tombol aksi (Edit & Delete) --}}
                            <td>
                                <div class="text-center">
                                    {{-- Buka modal update kategori --}}
                                    <button class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#modalUpdate{{ $item->id }}">Edit</button>
                                    {{-- Buka modal delete kategori --}}
                                    <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalDelete{{ $item->id }}">Delete</button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Modal Create --}}
        @include('back.category.create-modal')

        {{-- Modal Update --}}
        @include('back.category.update-modal')

        {{-- Modal Delete --}}
        @include('back.category.delete-modal')

    </main>
@endsection
