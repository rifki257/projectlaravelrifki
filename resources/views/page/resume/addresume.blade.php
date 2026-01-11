@extends('layout.master')

@section('content')
<div class="container">
    <div class="page-inner">
        <div class="card">
            <div class="card-header">
                <h5>Create data resume</h5>
            </div>
            <div class="card-body">
                <form action="/resume" method="POST">
                    @csrf
                    <div class="row">
                    <div class="col-12">
                    <div class="mt-3">
                    <label class="form-label">Judul</label>
                    <input type="text" class="form-control" name="judul" placeholder="Masukkan judul" value="{{old('judul')}}">
                    @error('judul')
                        <div id="emailHelp" class="form-text text-danger">{{$message}}</div>
                    @enderror
                    </div>
                    <div class="mt-3">
                    <label class="form-label">Tanggal</label>
                    <input type="date" class="form-control" name="tgl" >
                    @error('tgl')
                        <div id="emailHelp" class="form-text text-danger">{{$message}}</div>
                    @enderror
                    </div>
                    <div class="mt-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" id="deskripsiInput" class="form-control" rows="5" placeholder="Masukkan Deskripsi">{{old('deskripsi')}}</textarea>
                    @error('deskripsi')
                        <div id="emailHelp" class="form-text text-danger">{{$message}}</div>
                    @enderror
                    </div>
                    <a href="/resume" class="btn btn-secondary mt-3" style="width: 80px">Back</a>
                <button type="submit" class="btn btn-success mt-3" style="width: 80px">Save</button>
                </div>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection