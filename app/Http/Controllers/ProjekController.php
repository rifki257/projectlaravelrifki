<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\projek;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;

class ProjekController extends Controller
{
     public function getprojek()
    {
        $data = projek::all();
        return view('page.projek', compact('data'));
    }


    public function create()
    {
        return view('page.projek.addprojek'); //create
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'tgl' => 'required',
            'deskripsi' => 'required',
            'gambar'=> 'required|image|mimes:jpg,png,jpeg|max:5000',
        ],[
            'gambar.mimes'=>'gambar hanya boleh dengan format jpg,png,jpeg',
        ]);

        $judulFile = Str::random(5).'.'.$request->gambar->extension();
        $request->gambar->move(public_path('projekgambar'),$judulFile);
        // untuk menambahkan data 
        projek::create([
            'judul' => $request->judul,
            'tgl' => $request->tgl,
            'deskripsi' => $request->deskripsi,
            'gambar' =>$judulFile,
        ]);

        return redirect('/projek')->with('message', 'berhasil menambahkan');
    }
    //detail
    public function show($id)
    {
        $projek = projek::findOrFail($id);
        return view('page.projek.detail', compact('projek'));
    }

// edit
    public function edit($id){
        $projek = projek::findOrFail($id);
        return view('page.projek.edit', compact('projek'));
    }
    public function update($id, Request $request)
{
    $projek = projek::findOrFail($id);

    $data = [
        'judul' => $request->judul,
        'tgl' => $request->tgl,
        'deskripsi' => $request->deskripsi,
    ];

    if ($request->hasFile('gambar')) {
        $judulFile = Str::random(5).'.'.$request->gambar->extension();
        $request->gambar->move(public_path('projekgambar'), $judulFile);
        $data['gambar'] = $judulFile;
    }

    $projek->update($data);

    return redirect('/projek')->with('message', 'data berhasil di update');
    }

    public function destroy($id){
        projek::findOrFail($id)->delete();
        return Redirect('/projek')->with('message','data berhasil di hapus');
    }
}
