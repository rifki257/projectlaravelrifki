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
                    <p>Address:{{$kontak->address}}</p>
                    <p>Number:{{$kontak->number}}</p>
                    <p>Email:{{$kontak->email}}</p>
                    <a href="/kontak" class="btn btn-secondary" style="width: 80px">Back</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection