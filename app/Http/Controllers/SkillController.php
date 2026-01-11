<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\skill;
use Illuminate\Support\Facades\Redirect;

class SkillController extends Controller
{
    public function getskill()
    {
        $data = skill::all();
        return view('page.skill', compact('data'));
    }


    public function create()
    {
        return view('page.skill.addskill'); //create
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'persent' => 'required',
        ]);
        // untuk menambahkan data 
        skill::create([
            'nama' => $request->nama,
            'persent' => $request->persent,
        ]);

        return redirect('/skill')->with('message', 'berhasil menambahkan');
    }
    //detail
    public function show($id)
    {
        $skill = skill::findOrFail($id);
        return view('page.skill.detail', compact('skill'));
    }

// edit
    public function edit($id){
        $skill = skill::findOrFail($id);
        return view('page.skill.edit', compact('skill'));
    }
    public function update($id,Request $request){
    skill::where('id_skill',$id)->update([
        'nama'=>$request->nama,
        'persent'=>$request->persent,
    ]);
    return Redirect('skill')->with('message','data berhasil di update');
    }

    public function destroy($id){
        skill::findOrFail($id)->delete();
        return Redirect('/skill')->with('message','data berhasil di hapus');
    }
}
