@extends('layout.master')

@section('content')
<div class="container">
    <div class="page-inner">
        <div class="card">
            <div class="card-header">
                <h5>edit data skill</h5>
            </div>
            <div class="card-body">
                <form action="/skill/{{ $skill->id_skill }}" method="POST">
                    @method('PUT')
                    @csrf
                    <div class="row">
                    <div class="col-12">
                    <div class="mt-3">
                    <label class="form-label">Nama</label>
                    <input type="text" class="form-control" name="nama" value="{{ $skill->nama }}">
                    @error('nama')
                        <div id="emailHelp" class="form-text text-danger">{{$message}}</div>
                    @enderror
                    </div>
                    <div class="mt-3">
                    <label class="form-label">Persen</label>
                    <input type="text" class="form-control" name="persent" value="{{ $skill->persent }}">
                    @error('persent')
                        <div id="emailHelp" class="form-text text-danger">{{$message}}</div>
                    @enderror
                    </div>
                    <a href="/skill" class="btn btn-secondary mt-3" style="width: 80px">Back</a>
                <button type="submit" class="btn btn-success mt-3" style="width: 80px">Update</button>
                </div>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection