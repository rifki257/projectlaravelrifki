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
                    <p>Judul:{{$resume->judul}}</p>
                    <p>Tgl:{{$resume->tgl}}</p>
                    <p>Deskripsi:{{$resume->deskripsi}}</p>
                    <a href="/resume" class="btn btn-secondary" style="width: 80px">Back</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection