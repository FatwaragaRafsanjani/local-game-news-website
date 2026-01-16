@extends('back.layout.template')

@section('title', 'Dashboard - Admin')

@section('body')

    {{-- DASHBOARD BODY CONTENT --}}

    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 mb-5">

        {{-- Header Dashboard --}}
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
            <h1 class="h2">Dashboard</h1>
        </div>

        {{-- KARTU STATISTIK SINGKAT --}}
        <div class="row">
            {{-- Card Total Articles --}}
            <div class="col-6">
                <div class="card text-bg-primary mb-3" style="max-width: 100%">
                    <div class="card-header">Total Articles</div>
                    <div class="card-body">
                        <h5 class="card-title">{{ $total_articles }} Articles</h5>
                        <p class="card-text">
                            <a href="{{ url('article') }}" class="text-white">View</a>
                        </p>
                    </div>
                </div>
            </div>

            {{-- Card Total Categories --}}
            <div class="col-6">
                <div class="card text-bg-secondary mb-3" style="max-width: 100%">
                    <div class="card-header">Total Categories</div>
                    <div class="card-body">
                        <h5 class="card-title">{{ $total_categories }} Categories</h5>
                        <p class="card-text">
                            <a href="{{ url('categories') }}" class="text-white">View</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- TABEL ARTIKEL TERBARU --}}
        <div class="row">
            <div class="col-6">
                <h4>Latest Articles</h4>
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Created At</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        {{-- Looping data artikel terbaru --}}
                        @foreach ($latest_article as $item)
                            <tr class="text-center table-center">
                                <td>{{ $loop->iteration }}</td>
                                {{-- Judul ditruncate biar nggak terlalu panjang --}}
                                <td class="text-truncate" style="max-width: 200px;" title="{{ $item->title }}">
                                    {{ \Illuminate\Support\Str::limit($item->title, 80, '...') }}
                                </td>
                                <td>{{ $item->Category->name }}</td>
                                <td>{{ $item->created_at }}</td>
                                <td>
                                    <a href="{{ url('article/' . $item->id) }}" class="btn btm-sm btn-secondary">Detail</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- TABEL ARTIKEL POPULER --}}
            <div class="col-6">
                <h4>Popular Articles</h4>
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>View</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        {{-- Looping data artikel populer --}}
                        @foreach ($popular_article as $item)
                            <tr class="text-center table-center">
                                <td>{{ $loop->iteration }}</td>
                                <td class="text-truncate" style="max-width: 200px;" title="{{ $item->title }}">
                                    {{ \Illuminate\Support\Str::limit($item->title, 80, '...') }}
                                </td>
                                <td>{{ $item->Category->name }}</td>
                                <td>{{ $item->views }}x</td>
                                <td>
                                    <a href="{{ url('article/' . $item->id) }}" class="btn btm-sm btn-secondary">Detail</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{-- Card Total Visitors --}}
            <div class="col-4">
                <div class="card text-bg-success mb-3">
                    <div class="card-header">Total Visitors</div>
                    <div class="card-body">
                        <h5 class="card-title">
                            {{ number_format($visitor) }}
                        </h5>
                    </div>
                </div>
            </div>
        </div>

    </main>


@endsection
