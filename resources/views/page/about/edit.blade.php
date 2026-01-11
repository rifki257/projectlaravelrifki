@extends('layout.master')

@section('content')
<div class="container">
    <div class="page-inner">
        <div class="card">
            <div class="card-header">
                <h5>edit data about</h5>
            </div>
            <div class="card-body">
                <form action="/about/{{ $about->id_about }}" method="POST">
                    @method('PUT')
                    @csrf
                    <div class="row">
                        <div class="col-6">
                            <label class="form-label">Gambar</label>
                            @if ($about->gambar == null)
                                <p>Gambar tidak ada</p>
                                @else
                                <img src="{{ asset('aboutgambar/'.$about->gambar) }}" class="img-fluid" width="300" alt="">
                            @endif
                            
                        </div>
                    <div class="col-6">
                    <div class="mt-3">
                    <label class="form-label">nama</label>
                    <input type="text" class="form-control" name="nama" value="{{ $about->nama }}">
                    @error('nama')
                        <div id="emailHelp" class="form-text text-danger">{{$message}}</div>
                    @enderror
                    </div>
                    <div class="mt-3">
                    <label class="form-label">tgl_lahir</label>
                    <input type="date" class="form-control" name="tgl_lahir" value="{{ $about->tgl_lahir }}">
                    @error('tgl_lahir')
                        <div id="emailHelp" class="form-text text-danger">{{$message}}</div>
                    @enderror
                    </div>
                    <div class="mt-3">
                    <label class="form-label">job</label>
                    <input type="text" class="form-control" name="job" value="{{ $about->job }}">
                    @error('job')
                        <div id="emailHelp" class="form-text text-danger">{{$message}}</div>
                    @enderror
                    </div>
                    <div class="mt-3">
                    <label for="addressInput" class="form-label">address</label>
                    <textarea name="address" class="form-control" rows="5" value >{{ $about->address }}</textarea>
                    @error('address')
                        <div id="emailHelp" class="form-text text-danger">{{$message}}</div>
                    @enderror
                    </div>
                    <a href="/about" class="btn btn-secondary mt-3" style="width: 80px">Back</a>
                <button type="submit" class="btn btn-success mt-3" style="width: 80px">Update</button>
                </div>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection