<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\service;
use Illuminate\Support\Facades\Redirect;

class ServiceController extends Controller
{
    public function getService()
    {
        $data = Service::all();
        return view('page.service', compact('data'));
    }


    public function create()
    {
        return view('page.service.addservice'); //create
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'deskripsi' => 'required',
        ]);
        // untuk menambahkan data 
        service::create([
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect('/service')->with('message', 'berhasil menambahkan');
    }
    //detail
    public function show($id)
    {
        $service = Service::findOrFail($id);
        return view('page.service.detail', compact('service'));
    }

// edit
    public function edit($id){
        $service = service::findOrFail($id);
        return view('page.service.edit', compact('service'));
    }
    public function update($id,Request $request){
    service::where('id_service',$id)->update([
        'judul'=>$request->judul,
        'deskripsi'=>$request->deskripsi,
    ]);
    return Redirect('service')->with('message','data berhasil di update');
    }

    public function destroy($id){
        service::findOrFail($id)->delete();
        return Redirect('/service')->with('message','data berhasil di hapus');
    }
}
