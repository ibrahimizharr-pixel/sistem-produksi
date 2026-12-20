<?php

namespace App\Http\Controllers;

use App\Models\Material;
use Illuminate\Http\Request;

class MaterialController extends Controller
{
    public function index()
    {
        $materials = Material::withCount('workOrderMaterials')->orderBy('name')->get();
        return view('materials.index', compact('materials'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:40', 'unique:materials,code'],
            'name' => ['required', 'string', 'max:150'],
            'unit' => ['required', 'string', 'max:20'],
        ]);

        Material::create($data);
        return back()->with('success', 'Material berhasil ditambahkan.');
    }

    public function destroy(Material $material)
    {
        if ($material->workOrderMaterials()->exists()) {
            return back()->withErrors(['error' => 'Material tidak bisa dihapus karena sedang dipakai di Work Order.']);
        }
        $material->delete();
        return back()->with('success', 'Material dihapus.');
    }
}