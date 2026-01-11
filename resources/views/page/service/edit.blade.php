@extends('layout.master')

@section('content')
<div class="container">
    <div class="page-inner">
        <div class="card">
            <div class="card-header">
                <h5>edit data service</h5>
            </div>
            <div class="card-body">
                <form action="/service/{{ $service->id_service }}" method="POST">
                    @method('PUT')
                    @csrf
                    <div class="row">
                    <div class="col-12">
                    <div class="mt-3">
                    <label class="form-label">Judul</label>
                    <input type="text" class="form-control" name="judul" placeholder="Masukkan judul" value="{{ $service->judul }}">
                    @error('judul')
                        <div id="emailHelp" class="form-text text-danger">{{$message}}</div>
                    @enderror
                    </div>
                    <div class="mt-3">
                    <label for="DeskripsiInput" class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="5" placeholder="Masukkan deskripsi" value >{{ $service->deskripsi }}</textarea>
                    @error('deskripsi')
                        <div id="emailHelp" class="form-text text-danger">{{$message}}</div>
                    @enderror
                    </div>
                    <a href="/service" class="btn btn-secondary mt-3" style="width: 80px">Back</a>
                <button type="submit" class="btn btn-success mt-3" style="width: 80px">Update</button>
                </div>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection