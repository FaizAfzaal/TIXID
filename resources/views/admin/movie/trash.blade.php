@extends ('templates.app')

@section('content')
    <div class="container my-5">
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.movies.index') }}" class="btn btn-success">Kembali</a>
        </div>
        @if (Session::get('success'))
            <div class="alert alert-success ">{{ Session::get('success') }}</div>
        @endif
        <h5 class="mb-3">Data Film</h5>
        <table class="table table-bordered">
            <tr>
                <th>#</th>
                <th>Poster</th>
                <th>Judul Film</th>
                <th>Aksi</th>
            </tr>
            @foreach ($movieTrash as $key => $item)
                <tr>
                    <th>{{ $key + 1 }}</th>
                    <th>
                        {{-- asset() memanggil folder public --}}
                        <img src="{{ asset('storage/' . $item['poster']) }}" width="120">
                    </th>
                    <th>{{ $item['title'] }} </th>
                    <th class="d-flex">
                        <form action="{{ route('admin.movies.restore' , $item['id']) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-danger me-2">Kembalikan</button>
                        </form>
                        <form action="{{ route('admin.movies.delete_permanent' , $item['id']) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger me-2">Hapus</button>
                        </form>
                    </th>
                </tr>
            @endforeach
        </table>
    </div>
@endsection