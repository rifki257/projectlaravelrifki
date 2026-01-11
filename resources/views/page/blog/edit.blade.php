@extends('layout.master')

@section('content')
<div class="container">
    <div class="page-inner">
        <div class="card">
            <div class="card-header">
                <h5>edit data blog</h5>
            </div>
            <div class="card-body">
                <form action="/blog/{{ $blog->id_blog }}" enctype="multipart/form-data" method="POST">
                    @method('PUT')
                    @csrf
                    <div class="row">
                        <div class="col-6">
                            <label class="form-label d-flex">Gambar</label>
                            @if ($blog->gambar == null)
                                <p>Gambar tidak ada</p>
                                @else
                                <img src="{{ asset('bloggambar/'.$blog->gambar) }}" class="img-fluid" width="300" alt="">
                            @endif
                            
                        </div>
                    
                <div class="col-6">
                    <div class="mt-3">
                    <label class="form-label"></label>
                    <input type="file" class="form-control" name="gambar"   >
                    @error('gambar')
                        <div class="form-text text-danger">{{$message}}</div>
                    @enderror
                    </div>
                    <div class="mt-3">
                    <label class="form-label">Judul</label>
                    <input type="text" class="form-control" name="judul" value="{{ $blog->judul }}">
                    @error('judul')
                        <div id="emailHelp" class="form-text text-danger">{{$message}}</div>
                    @enderror
                    </div>
                    
                    <div class="mt-3">
                    <label class="form-label">Tanggal</label>
                    <input type="date" class="form-control" name="tgl" value="{{ $blog->tgl }}">
                    @error('tgl')
                        <div id="emailHelp" class="form-text text-danger">{{$message}}</div>
                    @enderror
                    </div>
                    <div class="mt-3">
                    <label class="form-label">Pengarang</label>
                    <input type="text" class="form-control" name="pengarang" value="{{ $blog->pengarang }}">
                    @error('pengarang')
                        <div id="emailHelp" class="form-text text-danger">{{$message}}</div>
                    @enderror
                    </div>
                    
                </div>
                <div class="col-12">
                    <div class="mt-3">
                    <label for="deskripsiInput" class="form-label">deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="5" value >{{ $blog->deskripsi }}</textarea>
                    @error('deskripsi')
                        <div id="emailHelp" class="form-text text-danger">{{$message}}</div>
                    @enderror
                    </div>
                    <a href="/blog" class="btn btn-secondary mt-3" style="width: 80px">Back</a>
                <button type="submit" class="btn btn-success mt-3" style="width: 80px">Update</button>
                </div>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection