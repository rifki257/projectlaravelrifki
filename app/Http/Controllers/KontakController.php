<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\kontak;
use Illuminate\Support\Facades\Redirect;

class KontakController extends Controller
{
   public function getkontak()
    {
        $data = kontak::all();
        return view('page.kontak', compact('data'));
    }


    public function create()
    {
        return view('page.kontak.addkontak'); //create
    }

    public function store(Request $request)
    {
        $request->validate([
            'address' => 'required',
            'number' => 'required',
            'email' => 'required',
        ]);
        // untuk menambahkan data 
        kontak::create([
            'address' => $request->address,
            'number' => $request->number,
            'email' => $request->email,
        ]);

        return redirect('/kontak')->with('message', 'berhasil menambahkan');
    }
    //detail
    public function show($id)
    {
        $kontak = kontak::findOrFail($id);
        return view('page.kontak.detail', compact('kontak'));
    }

// edit
    public function edit($id){
        $kontak = kontak::findOrFail($id);
        return view('page.kontak.edit', compact('kontak'));
    }
    public function update($id,Request $request){
    kontak::where('id_kontak',$id)->update([
        'address'=>$request->address,
        'number'=>$request->number,
        'email'=>$request->email,
    ]);
    return Redirect('kontak')->with('message','data berhasil di update');
    }

    public function destroy($id){
        kontak::findOrFail($id)->delete();
        return Redirect('/kontak')->with('message','data berhasil di hapus');
    }
}
