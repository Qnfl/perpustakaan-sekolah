<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Buku;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class TransaksiController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            'auth',
        ];
    }

    public function index()
    {
        $transaksis = Transaksi::with('user', 'buku')->get();
        return view('pages.transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        $users = User::all();
        $bukus = Buku::all();
        return view('pages.transaksi.create', compact('users', 'bukus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required|exists:users,nis',
            'kode' => 'required|exists:bukus,kode',
            'tanggal_pinjam' => 'required|date',
        ]);

        $user = User::where('nis', $request->nis)->first();
        $buku = Buku::where('kode', $request->kode)->first();

        // Cek apakah buku sedang dipinjam
        $bukuDipinjam = Transaksi::where('buku_id', $buku->id)
            ->where('status', 'dipinjam')
            ->exists();

        if ($bukuDipinjam) {
            return redirect()->back()->with('message', 'Buku ini sedang dipinjam dan belum dikembalikan!');
        }

        Transaksi::create([
            'user_id' => $user->id,
            'buku_id' => $buku->id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'status' => 'dipinjam',
        ]);

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil dibuat!');
    }

    public function edit(string $id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $users = User::all();
        $bukus = Buku::all();
        return view('pages.transaksi.edit', compact('transaksi', 'users', 'bukus'));
    }

    public function update(Request $request, string $id)
    {
        $this->validate($request, [
            'tanggal_kembali' => 'required|date',
        ]);

        $transaksi = Transaksi::findOrFail($id);
        $transaksi->tanggal_kembali = $request->get('tanggal_kembali');
        $transaksi->status = 'dikembalikan';
        $transaksi->save();

        return redirect()->route('transaksi.index')->with('message', 'Pengembalian buku berhasil');
    }

    public function destroy(string $id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->delete();

        return redirect()->route('transaksi.index')->with('success', 'Data transaksi berhasil dihapus');
    }
}
