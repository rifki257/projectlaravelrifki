@extends('layout.master')

@section('content')
    @if (session('message'))
        <div class="alert alert-primary">{{session('message')}}</div>
    @endif

<div class="card">
    <div class="card-header d-flex justify-content-between">
        <h5>Welcoome in kontak</h5>
        <a href="/kontak/create" class="btn btn-primary">Add data</a>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
    <thead>
    <tr class="text-center">
        <th scope="col">No</th>
        <th scope="col">Alamat</th>
        <th scope="col">Nomor</th>
        <th scope="col">Email</th>
        <th scope="col">Aksi</th>
    </tr>
    </thead>
   <tbody>
@foreach ($data as $item)
    <tr class="text-center">
        <th scope="row">{{ $loop->iteration }}</th>
        <td>{{ Str::limit($item->address, 19, '...') }}</td>
        <td>{{ Str::limit($item->number, 50, '...') }}</td>
        <td>{{ Str::limit($item->email, 50, '...') }}</td>

        <td>
            <a href="/kontak/{{ $item->id_kontak }}/edit" class="btn btn-success" style="width: 80px">Edit</a>
            <a href="/kontak/{{ $item->id_kontak }}" class="btn btn-secondary" style="width: 80px">Detail</a>

<button type="button" class="btn btn-danger" style="width: 80px" data-bs-toggle="modal" data-bs-target="#hapus{{ $item->id_kontak }}">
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
    <div class="modal fade" id="hapus{{ $item->id_kontak }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="/kontak/{{ $item->id_kontak }}" method="POST" class="modal-content">
        @csrf
        @method('DELETE')
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Danger!!</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        Apakah Anda yakin ingin menghapus data {{$item->address}}?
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