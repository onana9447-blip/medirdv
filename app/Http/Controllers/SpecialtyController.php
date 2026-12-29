<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Specialty;
use Illuminate\Support\Str;

class SpecialtyController extends Controller
{
    public function index()
    {
        return view('specialties.index', ['specialties' => Specialty::withCount('doctors')->orderBy('name')->paginate(20)]);
    }

    public function create()
    {
        return view('specialties.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120', 'unique:specialties,name'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);
        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['is_active'] = $request->boolean('is_active');
        Specialty::create($data);

        return redirect()->route('admin.specialties.index')->with('status', 'Spécialité créée.');
    }

    public function show(string $id)
    {
        return redirect()->route('admin.specialties.index');
    }

    public function edit(string $id)
    {
        $specialty = Specialty::findOrFail($id);

        return view('specialties.edit', compact('specialty'));
    }

    public function update(Request $request, string $id)
    {
        $specialty = Specialty::findOrFail($id);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120', 'unique:specialties,name,'.$specialty->id],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);
        $data['slug'] = $this->uniqueSlug($data['name'], $specialty->id);
        $data['is_active'] = $request->boolean('is_active');
        $specialty->update($data);

        return redirect()->route('admin.specialties.index')->with('status', 'Spécialité modifiée.');
    }

    public function destroy(string $id)
    {
        $specialty = Specialty::findOrFail($id);
        if ($specialty->doctors()->exists()) {
            return back()->withErrors(['specialty' => 'Cette spécialité est encore utilisée par des médecins et ne peut pas être supprimée.']);
        }
        $specialty->delete();

        return back()->with('status', 'Spécialité supprimée.');
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'specialite';
        $slug = $base;
        $i = 2;
        while (Specialty::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
