<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Scanner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ScannerController extends Controller
{
    /**
     * Display a listing of the scanners.
     */
    public function index()
    {
        $scanners = Scanner::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.scanners.index', compact('scanners'));
    }

    /**
     * Show the form for creating a new scanner.
     */
    public function create()
    {
        return view('admin.scanners.create');
    }

    /**
     * Store a newly created scanner in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:scanners',
            'username' => 'required|string|max:255|unique:scanners',
            'password' => 'required|string|min:6|confirmed',
        ]);

        Scanner::create([
            'name' => $request->name,
            'email' => $request->email,
            'username' => $request->username,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admin.scanners.index')
            ->with('success', 'تم إنشاء الماسح الضوئي بنجاح');
    }

    /**
     * Display the specified scanner.
     */
    public function show(Scanner $scanner)
    {
        return view('admin.scanners.show', compact('scanner'));
    }

    /**
     * Show the form for editing the specified scanner.
     */
    public function edit(Scanner $scanner)
    {
        return view('admin.scanners.edit', compact('scanner'));
    }

    /**
     * Update the specified scanner in storage.
     */
    public function update(Request $request, Scanner $scanner)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('scanners')->ignore($scanner->id)],
            'username' => ['required', 'string', 'max:255', Rule::unique('scanners')->ignore($scanner->id)],
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
            'username' => $request->username,
        ];

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $scanner->update($updateData);

        return redirect()->route('admin.scanners.index')
            ->with('success', 'تم تحديث الماسح الضوئي بنجاح');
    }

    /**
     * Remove the specified scanner from storage.
     */
    public function destroy(Scanner $scanner)
    {
        $scanner->delete();

        return redirect()->route('admin.scanners.index')
            ->with('success', 'تم حذف الماسح الضوئي بنجاح');
    }
}
