@extends('back.layout.template')

@section('title', 'List Users - Admin')

@section('body')

    {{-- BODY CONTENT --}}
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">

        {{-- Header Halaman --}}
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Users</h1>
        </div>

        <div class="mt-3">

            {{-- Tombol Create User (hanya untuk admin) --}}
            @if (auth()->user()->role == 1)
                <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#modalCreate">Register</button>
            @endif

            {{-- Tampilkan error validasi --}}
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

            {{-- Tampilkan pesan sukses --}}
            @if (session('success'))
                <div class="my-3">
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            {{-- TABEL DATA USER --}}
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Created At</th>
                        <th>Function</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($users as $item)
                        <tr>
                            {{-- Nomor urut --}}
                            <td>{{ $loop->iteration }}</td>

                            {{-- Nama & Email --}}
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->email }}</td>

                            {{-- Tanggal dibuat --}}
                            <td>{{ $item->created_at }}</td>

                            {{-- Tombol Aksi --}}
                            <td>
                                <div class="text-center">

                                    {{-- Tombol Approve / Non-Approve (khusus admin, dan bukan dirinya sendiri) --}}
                                    @if (auth()->user()->role == 1 && $item->id != auth()->user()->id)
                                        @if ($item->is_approved)
                                            <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#modalUnapprove{{ $item->id }}">
                                                Non-Approve
                                            </button>
                                        @else
                                            <button class="btn btn-success btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#modalApprove{{ $item->id }}">
                                                Approve
                                            </button>
                                        @endif
                                    @endif

                                    {{-- Tombol Edit --}}
                                    <button class="btn btn-secondary btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#modalUpdate{{ $item->id }}">
                                        Edit
                                    </button>

                                    {{-- Tombol Delete (khusus admin, dan bukan dirinya sendiri) --}}
                                    @if (auth()->user()->role == 1 && $item->id != auth()->user()->id)
                                        <button class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                            data-bs-target="#modalDelete{{ $item->id }}">
                                            Delete
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

        {{-- INCLUDE SEMUA MODAL --}}
        @include('back.user.create-modal')     {{-- Modal Create User --}}
        @include('back.user.update-modal')     {{-- Modal Update User --}}
        @include('back.user.delete-modal')     {{-- Modal Delete User --}}
        @include('back.user.approve-modal')    {{-- Modal Approve User --}}
        @include('back.user.unapprove-modal')  {{-- Modal Unapprove User --}}

    </main>
@endsection
