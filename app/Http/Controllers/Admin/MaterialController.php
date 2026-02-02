<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MaterialController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $materials = Material::latest()->paginate(10);
        return view('admin.materials.index', compact('materials'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.materials.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'files.*' => 'nullable|file|max:40960', // 10MB max per file
        ]);

        $material = Material::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        // Handle file uploads
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('materials', $filename, 'public');

                $material->addFile($filename, $file->getClientOriginalName(), $file->getSize());
            }
        }

        return redirect()->route('admin.materials.index')
            ->with('success', 'تم إضافة المادة التعليمية بنجاح');
    }

    /**
     * Display the specified resource.
     */
    public function show(Material $material)
    {
        return view('admin.materials.show', compact('material'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Material $material)
    {
        return view('admin.materials.edit', compact('material'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Material $material)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'files.*' => 'nullable|file|max:10240', // 10MB max per file
        ]);

        $material->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        // Handle new file uploads
        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('materials', $filename, 'public');

                $material->addFile($filename, $file->getClientOriginalName(), $file->getSize());
            }
        }

        return redirect()->route('admin.materials.index')
            ->with('success', 'تم تحديث المادة التعليمية بنجاح');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Material $material)
    {
        // Delete associated files from storage
        $files = $material->files ?? [];
        foreach ($files as $file) {
            if (isset($file['filename'])) {
                Storage::disk('public')->delete('materials/' . $file['filename']);
            }
        }

        $material->delete();

        return redirect()->route('admin.materials.index')
            ->with('success', 'تم حذف المادة التعليمية بنجاح');
    }

    /**
     * Remove a specific file from a material
     */
    public function removeFile(Material $material, $fileIndex)
    {
        $files = $material->files ?? [];

        if (isset($files[$fileIndex])) {
            // Delete file from storage
            $filename = $files[$fileIndex]['filename'];
            Storage::disk('public')->delete('materials/' . $filename);

            // Remove from material
            $material->removeFile($fileIndex);
        }

        return redirect()->back()->with('success', 'تم حذف الملف بنجاح');
    }
}
