@extends ('templates.app')

@section('content')
    <div class="container my-5">
        <div class="d-flex justify-content-end">          
            <a href="{{ route('admin.movies.export') }}" class="btn btn-secondary me-2">Export (.xlsx)</a>
            <a href="{{ route('admin.movies.create') }}" class="btn btn-success me-2">Tambah Data</a>
            <a href="{{ route('admin.movies.trash') }}" class="btn btn-success me-2">Data Sampah</a>
        </div>
        @if (Session::get('success'))
            <div class="alert alert-success ">{{ Session::get('success') }}</div>
        @endif
        <h5 class="mb-3">Data Film</h5>
        <table class="table table-bordered" id="tableMovie">
            <tr>
                <th>#</th>
                <th>Poster</th>
                <th>Judul Film</th>
                <th>Status Aktif</th>
                <th>Aksi</th>
            </tr>
        </table>
        <!-- Modal -->
        <div class="modal fade" id="modalDetail" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="modalDetailLabel">Detail Film</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" id="modalDetailBody">
                        ...
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary">Save changes</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

{{-- mengisi stack --}}

@push('script')
    <script>
        $(function(){
            $("#tableMovie").DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.movies.datatables') }}",
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                        { data: 'imgPoster', name: 'imgPoster', orderable: false,
                        searchable: false},
                        { data: 'title', name: 'title', orderable: true,
                        searchable: true},
                        { data: 'activeBadge', name: 'activeBadge', orderable: true,
                        searchable: true},
                        { data: 'btnActions', name: 'btnActions', orderable: false,
                        searchable: false}
                ]
            })
        })
        function showModal(item) {
            // item mengambil data film yang di klik
            // menyiapkan gambar dengan asset

            let image = "{{ asset('storage') }}/" + item.poster;

            let content = `
                <img src = "${image}" width="120" class="d-block mx-auto my-3">
                <ul>
                    <li>Judul : ${item.title}</li>
                    <li>Durasi : ${item.duration}</li>
                    <li>Genre : ${item.genre}</li>
                    <li>Sutradara : ${item.director}</li>
                    <li>Usia Minimal : <span class= "badge badge-danger"> ${item.age_rating} </span></li>
                    <li>Sinopsis : ${item.description}</li>
                    </ul>
            `;
            let modalDetailBody = document.querySelector("#modalDetailBody");
            modalDetailBody.innerHTML = content;
            let modalDetail = document.querySelector("#modalDetail");
            new bootstrap.Modal(modalDetail).show();

        }
    </script>
@endpush