<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use App\Models\Income;
use App\Models\Expen;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\IncomeExport;

class ReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $userId = auth()->id();

        $pemasukan = Income::where('user_id', $userId)->sum('amount');
        $pengeluaran = Expen::where('user_id', $userId)->sum('amount');
        $saldo = $pemasukan - $pengeluaran;

        $incomeList = Income::where('user_id', $userId)->latest()->get();
        $expenList = Expen::where('user_id', $userId)->latest()->get();

        return view('user.laporan.index', compact('pemasukan', 'pengeluaran', 'saldo', 'incomeList', 'expenList'));
    }

    public function index2(Request $request)
    {
        $search = $request->input('search_user');

        $users = \App\Models\User::with(['incomes', 'expens'])
            ->when($search, function ($query, $search) {
                $query->where('name', 'LIKE', "%{$search}%");
            })
            ->where(function ($q) {
                $q->has('incomes')->orHas('expens');
            })
            ->get();

        $laporan = $users->map(function ($user) {
            $pemasukan = $user->incomes->sum('amount');
            $pengeluaran = $user->expens->sum('amount');
            $saldo = $pemasukan - $pengeluaran;

            return [
                'user' => $user,
                'pemasukan' => $pemasukan,
                'pengeluaran' => $pengeluaran,
                'saldo' => $saldo,
                'incomes' => $user->incomes,
                'expens' => $user->expens,
            ];
        });

        return view('admin.laporan.index', compact('laporan', 'search'));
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Report $report)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Report $report)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Report $report)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Report $report)
    {
        //
    }

    public function exportExcel()
    {
        $fileName = 'laporan-keuangan.xlsx';
        return Excel::download(new IncomeExport, $fileName);
    }


}
