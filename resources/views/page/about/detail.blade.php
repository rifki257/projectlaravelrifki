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
                    @if ($about->gambar == null)
                                <p>Gambar tidak ada</p>
                                @else
                                <img src="{{asset('aboutgambar/'.$about->gambar)}}" class="img-fluid" width="300" alt="">
                            @endif
                    <p>Nama:{{$about->nama}}</p>
                    <p>Tgl_lahir:{{$about->tgl_lahir}}</p>
                    <p>Job:{{$about->job}}</p>
                    <p>Address:{{$about->address}}</p>
                    <a href="/about" class="btn btn-secondary" style="width: 80px">Back</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection