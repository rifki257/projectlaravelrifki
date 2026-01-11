@extends('layout.master')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">
            <h5>Ini adalah detail</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    @if ($blog->gambar == null)
                                <p>Gambar tidak ada</p>
                                @else
                                <img src="{{asset('bloggambar/'.$blog->gambar)}}" class="img-fluid" width="300" alt="">
                            @endif
                    <p>Judul:{{$blog->judul}}</p>
                    <p>Tgl:{{$blog->tgl}}</p>
                    <p>Pengarang:{{$blog->pengarang}}</p>
                    <p>Deskripsi:{{$blog->deskripsi}}</p>
                    <a href="/blog" class="btn btn-secondary" style="width: 80px">Back</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection