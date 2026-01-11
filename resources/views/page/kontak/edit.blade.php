@extends('layout.master')

@section('content')
<div class="container">
    <div class="page-inner">
        <div class="card">
            <div class="card-header">
                <h5>edit data kontak</h5>
            </div>
            <div class="card-body">
                <form action="/kontak/{{ $kontak->id_kontak }}" method="POST">
                    @method('PUT')
                    @csrf
                    <div class="row">
                    <div class="col-12">
                    <div class="mt-3">
                    <label class="form-label">address</label>
                    <textarea name="address" class="form-control" rows="5">{{ $kontak->address }}</textarea>
                    @error('address')
                        <div  class="form-text text-danger">{{$message}}</div>
                    @enderror
                    </div>
                    <div class="mt-3">
                    <label class="form-label">Number</label>
                    <input type="number" class="form-control" name="number" value="{{ $kontak->number }}">
                    @error('number')
                        <div class="form-text text-danger">{{$message}}</div>
                    @enderror
                    </div>
                    <div class="mt-3">
                    <label class="form-label">email</label>
                    <input type="text" class="form-control" name="email" value="{{ $kontak->email }}">
                    @error('email')
                        <div class="form-text text-danger">{{$message}}</div>
                    @enderror
                    </div>
                    <a href="/kontak" class="btn btn-secondary mt-3" style="width: 80px">Back</a>
                <button type="submit" class="btn btn-success mt-3" style="width: 80px">Update</button>
                </div>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection