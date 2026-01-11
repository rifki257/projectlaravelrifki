<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\about;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;

class AboutController extends Controller
{
    public function getabout()
    {
        $data = about::all();
        return view('page.about', compact('data'));
    }


    public function create()
    {
        return view('page.about.addabout'); //create
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'tgl_lahir' => 'required',
            'job' => 'required',
            'address' => 'required',
            'gambar'=> 'required|image|mimes:jpg,png,jpeg|max:5000',
        ],[
            'gambar.mimes'=>'gambar hanya boleh dengan format jpg,png,jpeg',
        ]);

        $namaFile = Str::random(5).'.'.$request->gambar->extension();
        $request->gambar->move(public_path('aboutgambar'),$namaFile);
        // untuk menambahkan data 
        about::create([
            'nama' => $request->nama,
            'tgl_lahir' => $request->tgl_lahir,
            'job' => $request->job,
            'address' => $request->address,
            'gambar' =>$namaFile,
        ]);

        return redirect('/about')->with('message', 'berhasil menambahkan');
    }
    //detail
    public function show($id)
    {
        $about = about::findOrFail($id);
        return view('page.about.detail', compact('about'));
    }

// edit
    public function edit($id){
        $about = about::findOrFail($id);
        return view('page.about.edit', compact('about'));
    }
    public function update($id, Request $request)
{
    $about = about::findOrFail($id);

    $data = [
        'nama' => $request->nama,
        'tgl_lahir' => $request->tgl_lahir,
        'job' => $request->job,
        'address' => $request->address,
    ];

    if ($request->hasFile('gambar')) {
        $namaFile = Str::random(5).'.'.$request->gambar->extension();
        $request->gambar->move(public_path('aboutgambar'), $namaFile);
        $data['gambar'] = $namaFile;
    }

    $about->update($data);

    return redirect('/about')->with('message', 'data berhasil di update');
    }

    public function destroy($id){
        about::findOrFail($id)->delete();
        return Redirect('/about')->with('message','data berhasil di hapus');
    }
}
