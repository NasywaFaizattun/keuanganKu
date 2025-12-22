<?php

namespace App\Http\Controllers;

use App\Models\Expen;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ExpenExport;
use Carbon\Carbon;

class ExpenController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $expens = Expen::where('user_id', auth()->id())->latest()->get();
        return view('user.pengeluaran.index', compact('expens'));
    }

    public function index2(Request $request)
    {
        $search = $request->input('search_user');

        $expens = Expen::with('user');

        $expens = $expens->latest()->get();

        return view('admin.pengeluaran.index', compact('expens', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('user.pengeluaran.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric',
            'date' => 'required|date',
            'description' => 'nullable|string',
        ]);

        $expen = new Expen();
        $expen->user_id = auth()->id();
        $expen->title = $request->title;
        $expen->amount = $request->amount;
        $expen->date = $request->date;
        $expen->description = $request->description;

        $expen->save();
        return redirect()->route('pengeluaran.index')->with('success', 'Pengeluaran berhasil ditambahkan.');

        // $userId = auth()->id();

        // $request->validate([
        //     'amount' => 'required|numeric|min:1',
        //     'description' => 'nullable|string|max:255',
        //     'date' => 'required|date',
        // ]);

        // $pemasukan = Income::where('user_id', $userId)->sum('amount');
        // $pengeluaran = Expen::where('user_id', $userId)->sum('amount');
        // $saldo = $pemasukan - $pengeluaran;

        // if ($request->amount > $saldo) {
        //     return redirect()->back()->with('error', 'Saldo tidak cukup untuk pengeluaran ini!');
        // }

        // Expen::create([
        //     'user_id' => $userId,
        //     'amount' => $request->amount,
        //     'description' => $request->description,
        //     'date' => $request->date,
        // ]);

        // return redirect()->back()->with('success', 'Pengeluaran berhasil ditambahkan!');

    }

    /**
     * Display the specified resource.
     */
    public function show(Expen $expen)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $expen = Expen::findOrFail($id);
        return view('user.pengeluaran.edit', compact('expen'));
    }


    public function update(Request $request, $id)
    {
        $expen = Expen::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric',
            'date' => 'required|date',
            'description' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $expen->title = $request->title;
        $expen->amount = $request->amount;
        $expen->date = $request->date;
        $expen->description = $request->description;

        $expen->save();
        return redirect()->route('pengeluaran.index')->with('success', 'Pengeluaran berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $expen = Expen::findOrFail($id);
        $expen->delete();
        return redirect()->route('admin.pengeluaran.index2')->with('success', 'Data pengeluaran berhasil dihapus!');
    }

    public function destroyUser($id)
    {
        $expen = Expen::findOrFail($id);
        $expen->delete();
        return redirect()->route('admin.pengeluaran.index2')->with('success', 'Data pengeluaran berhasil dihapus!');
    }

    public function exportExcel()
    {
        $fileName = 'data-pengeluaran.xlsx';
        return Excel::download(new ExpenExport, $fileName);
    }

    public function trash()
    {
        $expenTrash = Expen::onlyTrashed()->get();
        return view('admin.pengeluaran.trash', compact('expenTrash'));
    }

    public function restore($id)
    {
        $pengeluaran = Expen::onlyTrashed()->find($id);
        $pengeluaran->restore();
        return redirect()->route('admin.pengeluaran.index2')->with('success', 'Berhasil mengembalikan data!');
    }

    public function deletePermanent($id)
    {
        $expen = Expen::onlyTrashed()->find($id);
        $expen->forceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus seutuhnya!');
    }

}
