<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\Room;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class HomeController extends Controller
{
    public function index()
    {
        // Tujuan tombol bila pengunjung sudah login
        $home = null;
        if (Auth::check()) {
            $home = match (Auth::user()->role) {
                'Admin'   => route('admin'),
                'Pemilik' => route('pengguna'),
                default   => route('cari-hunian'),
            };
        }

        $isPenyewa = Auth::check() && Auth::user()->role === 'Penyewa';

        $featured = Property::with('rooms')
            ->where('active', true)
            ->latest()
            ->take(6)
            ->get()
            ->map(fn ($p) => [
                'name'     => $p->name,
                'type'     => $p->type,
                'location' => $p->location,
                'price'    => (int) $p->price,
                'image'    => $p->image ? Storage::url($p->image) : null,
                'ok'       => $p->rooms->isNotEmpty() ? $p->rooms->contains('status', 'Tersedia') : true,
                // Penyewa langsung ke detail; pengunjung lain diarahkan login atau dashboard-nya
                'url'      => $isPenyewa ? route('detail', $p->id) : ($home ?? route('login')),
            ]);

        $stats = [
            'properti' => Property::where('active', true)->count(),
            'kamar'    => Room::where('status', 'Tersedia')->count(),
            'pengguna' => User::where('role', '!=', 'Admin')->count(),
        ];

        return view('landing', compact('home', 'featured', 'stats'));
    }
}