<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Specialty;
use Illuminate\Support\Str;

class SpecialtyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('specialties.index',['specialties'=>Specialty::withCount('doctors')->orderBy('name')->paginate(20)]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('specialties.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data=$request->validate(['name'=>['required','string','max:120','unique:specialties,name'],'description'=>['nullable','string']]); $data['slug']=Str::slug($data['name']); Specialty::create($data); return redirect()->route('specialties.index')->with('status','Spécialité créée.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return redirect()->route('specialties.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $specialty=Specialty::findOrFail($id); return view('specialties.edit',compact('specialty'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $specialty=Specialty::findOrFail($id); $data=$request->validate(['name'=>['required','string','max:120','unique:specialties,name,'.$id],'description'=>['nullable','string']]); $data['slug']=Str::slug($data['name']); $specialty->update($data); return redirect()->route('specialties.index')->with('status','Spécialité modifiée.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $specialty=Specialty::findOrFail($id); abort_if($specialty->doctors()->exists(),422,'Cette spécialité est encore utilisée par des médecins.'); $specialty->delete(); return back()->with('status','Spécialité supprimée.');
    }
}
