<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Income;
use App\Models\Expen;
use App\Models\Tabungan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
   public function index(Request $request)
    {
        $search = $request->input('search_user');

        if ($search) {
            $users = User::where('name', 'LIKE', "%{$search}%")->get();
            $userIds = $users->pluck('id'); // ambil id user hasil filter
        } else {
            $users = User::all();
            $userIds = $users->pluck('id'); // semua user
        }

        $incomes = Income::with('user')
            ->whereIn('user_id', $userIds) // filter sesuai user
            ->select('id', 'user_id', 'title', 'amount', 'date')
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($a) {
                $a->type = 'Pemasukan';
                return $a;
            });

        $expens = Expen::with('user')
            ->whereIn('user_id', $userIds) // filter sesuai user
            ->select('id', 'user_id', 'title', 'amount', 'date')
            ->latest()
            ->take(5)
            ->get()
            ->map(function ($a) {
                $a->type = 'Pengeluaran';
                return $a;
            });

        $activities = collect([...$incomes, ...$expens])
            ->sortByDesc('date')
            ->take(10);

        return view('admin.dashboard', compact('users', 'search', 'activities'));
    }

    public function tabungan()
    {
        $userId = auth()->id();

        $pendapatan = Income::where('user_id', $userId)->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year) ->sum('amount');

        $pengeluaran = Expen::where('user_id', $userId)->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->sum('amount');

        $saldo_total = $pendapatan - $pengeluaran;
        $tabungan_total = Tabungan::where('user_id', $userId)->sum('saldo');

        return view('home', compact('pendapatan', 'pengeluaran', 'saldo_total', 'tabungan_total'));
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email:dns',
            'password' => 'required'
        ], [
            'name.required' => 'Nama lengkap wajib di isi',
            'name.min' => 'Nama lengkap minimal 3 karakter',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Email diisi dengan data valid',
            'password.required' => 'Password wajib diisi'
        ]);

        $createData = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user'
        ]);

        if ($createData) {
            return redirect()->route('login')->with('success', 'Berhasil membuat akun. Silahkan login');
        } else {
            return redirect()->back()->with('error', 'Gagal! silahkan coba lagi.');
        }
    }

    public function loginAuth(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);

        $data = $request->only(['email', 'password']);
        if (Auth::attempt($data)) {
            if (Auth::user()->role == 'admin') {
                return redirect()->route('admin.dashboard')->with('success', 'Berhasil login!');
            } else {
                return redirect()->route('home')->with('success', 'Berhasil login!');
            }
        }

        return redirect()->back()->with('error', 'Gagal! Pastikan email dan password sesuai.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        return redirect()->route('landing')->with('logout', 'Anda sudah logout! Silahkan login kembali untuk akses lengkap');
    }
}
