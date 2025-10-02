<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePesertaRequest;
use App\Models\Peserta;
use Illuminate\Http\Request;

class PesertaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $pesertas = Peserta::where('nama', 'like', '%' . $search . '%')
            ->orWhere('email', 'like', '%' . $search . '%')
            ->orWhere('umur', 'like', '%' . $search . '%')
            ->orWhere('tanggal_lahir', 'like', '%' . $search . '%')
            ->orWhere('nomor_telepon', 'like', '%' . $search . '%')
            ->orderBy('id', 'asc')
            ->paginate(5);
        return view('peserta.index', compact('pesertas', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('peserta.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePesertaRequest $request)
    {
        $validated = $request->validated();
        Peserta::create($validated);
        return redirect()->route('peserta.index')->with('success', 'Data peserta berhasil di CREATE');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $peserta = Peserta::findOrFail($id);
        return view('peserta.show', compact('peserta'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $peserta = Peserta::findOrFail($id);
        return view('peserta.edit', compact('peserta'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validated();
        $peserta = Peserta::findOrFail($id);
        $peserta->update($validated);
        return redirect('/peserta')->with('success', 'Data peserta berhasil di UPDATE');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $peserta = Peserta::findOrFail($id);
        $peserta->delete();
        return redirect('/peserta')->with('success', 'Data peserta berhasil di DELETE');
    }
}
