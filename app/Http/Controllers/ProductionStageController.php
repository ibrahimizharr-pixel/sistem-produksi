<?php

namespace App\Http\Controllers;

use App\Models\ProductionStage;
use Illuminate\Http\Request;

class ProductionStageController extends Controller
{
    public function index()
    {
        $stages = ProductionStage::orderBy('id')->get();
        return view('stages.index', compact('stages'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:production_stages,name'],
            'description' => ['nullable', 'string'],
            'default_duration_hours' => ['nullable', 'numeric', 'min:0'],
        ]);

        ProductionStage::create($data);
        return back()->with('success', 'Tahapan produksi berhasil ditambahkan.');
    }

    public function update(Request $request, ProductionStage $stage)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:production_stages,name,' . $stage->id],
            'description' => ['nullable', 'string'],
            'default_duration_hours' => ['nullable', 'numeric', 'min:0'],
        ]);

        $stage->update($data);
        return back()->with('success', 'Tahapan produksi diperbarui.');
    }

    public function destroy(ProductionStage $stage)
    {
        try {
            $stage->delete();
            return back()->with('success', 'Tahapan produksi dihapus.');
        } catch (\Throwable $e) {
            return back()->withErrors(['error' => 'Tahapan tidak bisa dihapus karena sudah dipakai di routing/work order.']);
        }
    }
}