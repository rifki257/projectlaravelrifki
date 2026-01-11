@extends('layout.master')

@section('content')
<div class="container">
    <div class="page-inner">
        <div class="card">
            <div class="card-header">
                <h5>Create data about</h5>
            </div>
            <div class="card-body">
                <form action="/about" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                    <div class="col-6">
                    <div class="mt-3">
                    <label class="form-label">Gambar</label>
                    <input type="file" class="form-control" name="gambar">
                    @error('gambar')
                        <div class="form-text text-danger">{{$message}}</div>
                    @enderror
                    </div>
                    <div class="mt-3">
                    <label class="form-label">Nama</label>
                    <input type="text" class="form-control" name="nama" placeholder="Masukkan nama">
                    @error('nama')
                        <div id="emailHelp" class="form-text text-danger">{{$message}}</div>
                    @enderror
                    </div>
                    
                </div>
                <div class="col-6"> <div class="mt-3">
                    <label class="form-label">Tgl Lahir</label>
                    <input type="date" class="form-control" name="tgl_lahir" >
                    @error('tg_lahir')
                        <div id="emailHelp" class="form-text text-danger">{{$message}}</div>
                    @enderror
                    </div>
                    <div class="mt-3">
                    <label class="form-label">Job</label>
                    <input type="text" class="form-control" name="job" placeholder="Masukkan job" value="{{old('job')}}">
                    @error('job')
                        <div id="emailHelp" class="form-text text-danger">{{$message}}</div>
                    @enderror
                    </div>
                    </div>
                <div class="col-12">
                    <div class="mt-3">
                    <label class="form-label">Address</label>
                    <textarea name="address" id="addressInput" class="form-control" rows="5" placeholder="Masukkan Deskripsi">{{old('nama')}}</textarea>
                    @error('address')
                        <div id="emailHelp" class="form-text text-danger">{{$message}}</div>
                    @enderror
                    </div>
                    <a href="/about" class="btn btn-secondary mt-3" style="width: 80px">Back</a>
                <button type="submit" class="btn btn-success mt-3" style="width: 80px">Save</button>
                </div>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection