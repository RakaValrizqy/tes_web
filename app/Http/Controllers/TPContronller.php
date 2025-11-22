<?php

namespace App\Http\Controllers;

use App\Models\TP;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

use function Laravel\Prompts\error;

class TPContronller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tps = TP::all();
        return view('index', [
            'tps' => $tps
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
        $data = $request->validate([
            'judul' => 'required',
            'sub_judul' => 'required',
            'kategori' => 'required',
            'deadline_tp' => 'required',
            'deskripsi' => 'required'
        ]);
        TP::create($data);
        return Redirect::route('tps.index')->with('success', 'TP berhasil diubah!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $tp = TP::findOrFail($id);
        return view('edit', compact('tp'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $tp = TP::findOrFail($id);

        $data = $request->validate([
            'judul' => 'required',
            'sub_judul' => 'required',
            'kategori' => 'required',
            'deadline_tp' => 'required',
            'deskripsi' => 'required'
        ]);

        $tp->update($data);

        return Redirect::route('tps.index')->with('success', 'TP berhasil diubah!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        TP::destroy($id);
        return redirect()->route('tps.index')->with('success', 'TP berhasil dihapus!');   
    }
}
