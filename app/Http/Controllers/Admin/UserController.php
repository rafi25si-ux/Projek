<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::withCount('reservasis')
            ->where('role', 'pelanggan');

        if ($request->filled('cari')) {
            $keyword = '%' . trim($request->cari) . '%';
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', $keyword)
                  ->orWhere('email', 'like', $keyword)
                  ->orWhere('no_hp', 'like', $keyword);
            });
        }

        $users = $query->latest()->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function toggleStatus(User $user)
    {
        abort_if($user->role === 'admin', 403, 'Akun Admin tidak dapat dinonaktifkan.');

        $statusBaru = $user->status === 'aktif' ? 'nonaktif' : 'aktif';
        $user->update(['status' => $statusBaru]);

        return back()->with('success', 'Status akun ' . $user->name . ' diubah menjadi ' . $statusBaru . '.');
    }
}