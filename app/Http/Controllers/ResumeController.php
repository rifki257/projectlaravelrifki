<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\resume;
use Illuminate\Support\Facades\Redirect;

class ResumeController extends Controller
{
    public function getresume()
    {
        $data = resume::all();
        return view('page.resume', compact('data'));
    }


    public function create()
    {
        return view('page.resume.addresume'); //create
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'tgl' => 'required',
            'deskripsi' => 'required',
        ]);
        // untuk menambahkan data 
        resume::create([
            'judul' => $request->judul,
            'tgl' => $request->tgl,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect('/resume')->with('message', 'berhasil menambahkan');
    }
    //detail
    public function show($id)
    {
        $resume = resume::findOrFail($id);
        return view('page.resume.detail', compact('resume'));
    }

// edit
    public function edit($id){
        $resume = resume::findOrFail($id);
        return view('page.resume.edit', compact('resume'));
    }
    public function update($id,Request $request){
    resume::where('id_resume',$id)->update([
        'judul'=>$request->judul,
        'tgl'=>$request->tgl,
        'deskripsi'=>$request->deskripsi,
    ]);
    return Redirect('resume')->with('message','data berhasil di update');
    }

    public function destroy($id){
        resume::findOrFail($id)->delete();
        return Redirect('/resume')->with('message','data berhasil di hapus');
    }
}
