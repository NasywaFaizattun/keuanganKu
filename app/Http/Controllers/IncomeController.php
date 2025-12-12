<?php

namespace App\Http\Controllers;

use App\Models\Income;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\IncomeExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class IncomeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $incomes = Income::where('user_id', auth()->id())->latest()->get();
        return view('user.pemasukan.index', compact('incomes'));
    }

    public function index2(Request $request)
    {
        $search = $request->input('search_user');
        $incomes = Income::with('user');
        $incomes = $incomes->latest()->get();

        return view('admin.pemasukan.index', compact('incomes', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('user.pemasukan.create');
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
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $income = new Income();
        $income->user_id = auth()->id();
        $income->title = $request->title;
        $income->amount = $request->amount;
        $income->date = $request->date;
        $income->description = $request->description;

        if ($request->hasFile('photo')) {
            $income->photo = $request->file('photo')->store('income_photos', 'public');
        }

        $income->save();
        return redirect()->route('pemasukan.index')->with('success', 'Pemasukan berhasil ditambahkan.');
    }


    /**
     * Display the specified resource.
     */
    public function show(Income $income)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $income = Income::findOrFail($id);
        return view('user.pemasukan.edit', compact('income'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric',
            'date' => 'required|date',
            'description' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $income = Income::findOrFail($id);

        Income::where('id', $id)->update([
            'title' => $request->title,
            'amount' => $request->amount,
            'date' => $request->date,
            'description' => $request->description,
            'user_id' => auth()->id()
        ]);

        if ($request->hasFile('photo')) {

            $income->photo = $request->file('photo')->store('income_photos', 'public');
            $income->save();
        }

        return redirect()->route('pemasukan.index')->with('success', 'Pemasukan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroyAdmin($id)
    {
        $income = Income::findOrFail($id);

        $income->delete();
        return redirect()->route('admin.pemasukan.index2')->with('success', 'Data pemasukan berhasil dihapus!');
    }

    public function destroy($id)
    {
        $income = Income::findOrFail($id);

        if ($income->photo) {
            \Storage::disk('public')->delete($income->photo);
        }

        $income->delete();
        return redirect()->route('pemasukan.index')->with('success', 'Data pemasukan berhasil dihapus!');
    }

    public function trash()
    {
        $incomeTrash = Income::onlyTrashed()->get();
        return view('admin.pemasukan.trash', compact('incomeTrash'));
    }

    public function restore($id)
    {
        $pemasukan = Income::onlyTrashed()->find($id);
        $pemasukan->restore();
        return redirect()->route('admin.pemasukan.index2')->with('success', 'Berhasil mengembalikan data!');
    }

    public function deletePermanent($id)
    {
        $income = Income::onlyTrashed()->find($id);
        $income->forceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus seutuhnya!');
    }

    public function exportExcel()
    {
        $fileName = 'data-pemasukan.xlsx';
        return Excel::download(new IncomeExport, $fileName);
    }

    public function exportIncomePdf()
    {
        $incomes = Income::with('user')->get();
        $pdf = Pdf::loadView('admin.pemasukan.export', compact('incomes'));
        return $pdf->download('Incomes.pdf');
    }

    public function dataIncomeChart()
    {
        $months = collect();
        for ($i = 11; $i >= 0; $i--) {
            $months->push(now()->subMonths($i)->format('Y-m'));
        }

        $incomes = Income::whereBetween('created_at', [now()->subMonths(11)->startOfMonth(), now()->endOfMonth()])
            ->get()
            ->groupBy(function($item) {
                return Carbon::parse($item->created_at)->format('Y-m');
            });

        $labels = [];
        $data = [];

        foreach ($months as $month) {
            $labels[] = Carbon::parse($month . '-01')->format('M Y');
            $data[] = isset($incomes[$month]) ? count($incomes[$month]) : 0;
        }

        return response()->json([
            'labels' => $labels,
            'data' => $data
        ]);
    }
}
