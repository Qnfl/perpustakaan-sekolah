<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class UserController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            'auth',
        ];
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $users = User::when($search, function ($query) use ($search) {
            return $query->where('name', 'like', "%{$search}%")
                         ->orWhere('nis', 'like', "%{$search}%");
        })->latest()->paginate(10)->withQueryString();

        return view('pages.user.index', compact('users'));
    }

    public function create()
    {
        return view('pages.user.create');
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'nis' => 'required|unique:users,nis',
            'name' => 'required',
            'kelas' => 'required',
            'jurusan' => 'required',
            'role' => 'required|in:admin,siswa',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|same:password_confirmation',
        ]);

        User::create([
            'nis' => $request->get('nis'),
            'name' => $request->get('name'),
            'kelas' => $request->get('kelas'),
            'jurusan' => $request->get('jurusan'),
            'role' => $request->get('role'),
            'email' => $request->get('email'),
            'password' => Hash::make($request->get('password')),
        ]);

        return redirect()->route('anggota.index')->with('success', 'Anggota berhasil ditambahkan');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('pages.user.edit', compact('user'));
    }

    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);
        
        $this->validate($request, [
            'nis' => 'required|unique:users,nis,' . $user->id,
            'name' => 'required',
            'kelas' => 'required',
            'jurusan' => 'required',
            'role' => 'required|in:admin,siswa',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:8|confirmed',
        ]);

        $user->nis = $request->get('nis');
        $user->name = $request->get('name');
        $user->kelas = $request->get('kelas');
        $user->jurusan = $request->get('jurusan');
        $user->role = $request->get('role');
        $user->email = $request->get('email');
        
        if ($request->filled('password')) {
            $user->password = Hash::make($request->get('password'));
        }
        
        $user->save();

        return redirect()->route('anggota.index')->with('success', 'Data anggota berhasil diperbarui');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('anggota.index')->with('success', 'Anggota berhasil dihapus.');
    }
}
