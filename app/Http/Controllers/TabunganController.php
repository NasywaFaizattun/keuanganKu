<?php

namespace App\Http\Controllers;

use App\Models\Tabungan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TabunganExport;

class TabunganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tabungans = Tabungan::where('user_id', Auth::id())->with('records')->get();
        return view('user.tabungan.index', compact('tabungans'));
    }

    public function tabungan()
    {
        $tabungans = Tabungan::where('user_id', Auth::id())->with('records')->get();
        return view('home', compact('tabungans'));
    }

    public function index2(Request $request)
    {
        $search = $request->input('search_user');

        $tabungans = Tabungan::with(['user', 'records']);

        if ($search) {
            $tabungans = $tabungans->whereHas('user', function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%");
            });
        }

        $tabungans = $tabungans->latest()->get();

        return view('admin.tabungan.index', compact('tabungans', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_tabungan' => 'required|string|max:255',
            'jumlah_target' => 'required|numeric|min:1',
            'jangka_waktu' => 'required|integer|min:1',
        ]);

        Tabungan::create([
            'user_id' => Auth::id(),
            'nama_tabungan' => $request->nama_tabungan,
            'jumlah_target' => $request->jumlah_target,
            'jangka_waktu' => $request->jangka_waktu,
            'saldo' => 0,
            'status' => 'aktif',
        ]);


        return redirect()->back()->with('success', 'Tabungan berhasil dibuat');
    }

    public function nabung(Request $request, Tabungan $tabungan)
    {
        $request->validate([
            'jumlah' => 'required|numeric|min:1',
        ]);

        $tabungan->records()->create([
            'jumlah' => $request->jumlah,
        ]);

        $tabungan->saldo += $request->jumlah;

        if ($tabungan->saldo >= $tabungan->jumlah_target) {
            $tabungan->status = 'selesai';
        }

        $tabungan->save();

        return redirect()->back()->with('success', 'Berhasil menabung!');
    }

    public function showUserTabungan($id)
    {
        $tabungans = Tabungan::where('user_id', $id)->with('records')->get();
        return view('admin.tabungan.index', compact('tabungans'));
    }

    /**
     * Display the specified resource.
     */
    public function show(tabungan $tabungan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(tabungan $tabungan)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, tabungan $tabungan)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $tabungan = Tabungan::findOrFail($id);
        $tabungan->records()->delete();
        $tabungan->delete();
        return redirect()->route('admin.tabungan.index')->with('success', 'Data tabungan berhasil dihapus!');
    }

    public function exportExcel()
    {
        $fileName = 'data-tabungan.xlsx';
        return Excel::download(new TabunganExport, $fileName);
    }

    public function trash()
    {
        $tabunganTrash = Tabungan::onlyTrashed()->with(['user', 'records'])->get();

        return view('admin.tabungan.trash', compact('tabunganTrash'));
    }

    public function restore($id)
    {
        $tabungan = Tabungan::onlyTrashed()->find($id);
        $tabungan->restore();
        return redirect()->route('admin.tabungan.index')->with('success', 'Berhasil mengembalikan data!');
    }

    public function deletePermanent($id)
    {
        $tabungan = Tabungan::onlyTrashed()->find($id);
        $tabungan->forceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus seutuhnya!');
    }
}
