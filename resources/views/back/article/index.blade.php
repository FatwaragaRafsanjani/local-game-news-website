@extends('back.layout.template') 
{{-- extend layout utama backend --}}

@push('css')
    {{-- CSS tambahan khusus halaman ini --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.1/css/dataTables.bootstrap5.css">
    <link rel="stylesheet" href="{{ asset('back/css/custom.css') }}">
@endpush

@section('title', 'List Articles - Admin')

@section('body')
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
        {{-- header halaman --}}
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Articles</h1>
        </div>

        <div class="mt-3">
            {{-- tombol tambah artikel --}}
            <a href="{{ url('article/create') }}" class="btn btn-success mb-3">Create</a>

            {{-- tampilkan error validasi jika ada --}}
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

            {{-- notifikasi sukses (pakai SweetAlert) --}}
            <div class="swal" data-swal="{{ session('success') }}">
                <div class="table-responsive mb-5">
                    {{-- tabel untuk DataTables --}}
                    <table id="dataTable" class="table table-striped table-bordered table-center pb-50">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Views</th>
                                <th>Status</th>
                                <th>Publish Date</th>
                                <th>Carousel</th> {{-- kolom untuk toggle carousel --}}
                                <th>Function</th> {{-- tombol edit/delete --}}
                            </tr>
                        </thead>
                        <tbody>
                            {{-- data akan diisi otomatis oleh DataTables --}}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
@endsection

@push('js')
    {{-- library JS --}}
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.3/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.1/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.3.1/js/dataTables.bootstrap5.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- script sweetalert untuk pesan sukses & konfirmasi delete --}}
    <script>
        const swal = $('.swal').data('swal');

        if (swal) {
            Swal.fire({
                'title': 'Success',
                'text': swal,
                'icon': 'success'
            })
        }

        // fungsi untuk delete artikel
        function deleteArticle(e) {
            let id = e.getAttribute('data-id');

            Swal.fire({
                title: 'Delete',
                text: 'Are you sure?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Delete!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        type: 'DELETE',
                        url: '/article/' + id,
                        dataType: "json",
                        success: function(response) {
                            Swal.fire({
                                title: 'Success',
                                text: response.message,
                                icon: 'success',
                            }).then((result) => {
                                // reload halaman agar tabel update
                                window.location.href = '/article';
                            })
                        },
                        error: function(xhr, ajaxOptions, thrownError) {
                            alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
                        }
                    });
                }
            });
        }
    </script>

    {{-- konfigurasi DataTables dan toggle carousel --}}
    <script>
        $(document).ready(function() {
            $('#dataTable').DataTable({
                processing: true,
                serverside: true, // pakai AJAX server-side
                ajax: '{{ url()->current() }}', // ambil data dari route saat ini
                columnDefs: [{
                    targets: 1, // kolom ke-2 (Title)
                    render: function(data, type, row) {
                        if (type === 'display' && data.length > 80) {
                            return '<span title="' + data + '">' + data.substr(0, 80) + '…</span>';
                        }
                        return data;
                    }
                }],
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', className: 'text-center table-center' },
                    { data: 'title', name: 'title', className: 'text-start text-wrap' },
                    { data: 'category_id', name: 'category_id', className: 'text-center table-center' },
                    { data: 'views', name: 'views', className: 'text-center table-center' },
                    { data: 'status', name: 'status', className: 'text-center table-center' },
                    { data: 'publish_date', name: 'publish_date', className: 'text-center table-center' },

                    // kolom toggle carousel
                    { data: 'is_carousel', name: 'is_carousel', className: 'text-center table-center', orderable: false, searchable: false },

                    // tombol aksi edit/delete
                    { data: 'button', name: 'button', className: 'text-center table-center' },
                ]
            });
        });

        // fungsi untuk centang carousel
        $(document).on('change', '.set-carousel', function() {
            let id = $(this).data('id');
            let is_carousel = $(this).is(':checked') ? 1 : 0;
            let checkbox = $(this);

            $.ajax({
                url: '/articles/' + id + '/set-carousel',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    is_carousel: is_carousel
                },
                success: function(res) {
                    if (res.status === 'error') {
                        alert(res.message);
                        checkbox.prop('checked', !is_carousel); // rollback checkbox jika gagal
                    }
                },
                error: function(err) {
                    alert(err.responseJSON.message);
                    checkbox.prop('checked', !is_carousel);
                }
            });
        });
    </script>
@endpush
