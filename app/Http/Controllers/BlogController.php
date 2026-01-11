<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\blog;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Illuminate\Support\Str;


class BlogController extends Controller
{
    public function getblog()
    {
        $data = blog::all();
        return view('page.blog', compact('data'));
    }


    public function create()
    {
        return view('page.blog.addblog'); //create
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'tgl' => 'required',
            'pengarang' => 'required',
            'deskripsi' => 'required',
            'gambar'=> 'required|image|mimes:jpg,png,jpeg|max:5000',
        ],[
            'gambar.mimes'=>'gambar hanya boleh dengan format jpg,png,jpeg',
        ]);

        $namaFile = Str::random(5).'.'.$request->gambar->extension();
        $request->gambar->move(public_path('bloggambar'),$namaFile);
        
        // untuk menambahkan data 
        blog::create([
            'judul' => $request->judul,
            'tgl' => $request->tgl,
            'pengarang' => $request->pengarang,
            'deskripsi' => $request->deskripsi,
            'gambar' =>$namaFile,
        ]);

        return redirect('/blog')->with('message', 'berhasil menambahkan');
    }
    //detail
    public function show($id)
    {
        $blog = blog::findOrFail($id);
        return view('page.blog.detail', compact('blog'));
    }

    // edit
    public function edit($id)
    {
        $blog = blog::findOrFail($id);
        return view('page.blog.edit', compact('blog'));
    }
    public function update($id, Request $request)
{
    $blog = blog::findOrFail($id);

    $data = [
        'judul' => $request->judul,
        'tgl' => $request->tgl,
        'pengarang' => $request->pengarang,
        'deskripsi' => $request->deskripsi,
    ];

    if ($request->hasFile('gambar')) {
        $namaFile = Str::random(5).'.'.$request->gambar->extension();
        $request->gambar->move(public_path('bloggambar'), $namaFile);
        $data['gambar'] = $namaFile;
    }

    $blog->update($data);

    return redirect('/blog')->with('message', 'data berhasil di update');
}


    public function destroy($id)
    {
        blog::findOrFail($id)->delete();
        return Redirect('/blog')->with('message', 'data berhasil di hapus');
    }
}
