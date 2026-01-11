@extends('layout.master')

@section('content')
    @if (session('message'))
        <div class="alert alert-primary">{{session('message')}}</div>
    @endif

<div class="card">
    <div class="card-header d-flex justify-content-between">
        <h5>Welcoome in about</h5>
        <a href="/about/create" class="btn btn-primary">Add data</a>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
    <thead>
    <tr class="text-center">
        <th scope="col">No</th>
        <th scope="col">Gambar</th>
        <th scope="col">Nama</th>
        <th scope="col">Tgl lahir</th>
        <th scope="col">Job</th>
        <th scope="col">Address</th>
        <th scope="col">Aksi</th>
    </tr>
    </thead>
    <tbody>
@foreach ($data as $item)
    <tr class="text-center align-middle">
        <th scope="row">{{ $loop->iteration }}</th>
         <td>@if ($item->gambar == null)
                                <p>Gambar tidak ada</p>
                                @else
                                <img src="{{asset('aboutgambar/'.$item->gambar)}}" class="img-fluid" width="50" alt="">
                            @endif</td>
        <td>{{ Str::limit($item->nama, 19, '...') }}</td>
        <td>{{ Str::limit($item->tgl_lahir, 50, '...') }}</td>
        <td>{{ Str::limit($item->job, 50, '...') }}</td>
        <td>{{ Str::limit($item->address, 50, '...') }}</td>

        <td>
            <a href="/about/{{ $item->id_about }}/edit" class="btn btn-success" style="width: 80px">Edit</a>
            <a href="/about/{{ $item->id_about }}" class="btn btn-secondary" style="width: 80px">Detail</a>

<button type="button" class="btn btn-danger" style="width: 80px" data-bs-toggle="modal" data-bs-target="#hapus{{ $item->id_about }}">
Delete
</button>
        </td>
    </tr>
@endforeach
</tbody>
</table>
    </div>
</div>
@foreach ($data as $item )
    <div class="modal fade" id="hapus{{ $item->id_about }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="/about/{{ $item->id_about }}" method="POST" class="modal-content">
        @csrf
        @method('DELETE')
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Danger!!</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Apakah Anda yakin ingin menghapus data {{$item->nama}}?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-danger">Delete</button>
      </div>
    </form>
  </div>
</div>
@endforeach
@endsection