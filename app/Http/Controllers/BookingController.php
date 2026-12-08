<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Property;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    // Halaman pemesanan (Langkah 1)
    public function create(Request $request, Property $property)
    {
        abort_unless($property->active, 404);
        $property->load('rooms');

        // Hanya kamar yang masih tersedia
        $rooms = $property->rooms->where('status', 'Tersedia')->values()->map(fn ($r) => [
            'id'         => $r->id,
            'name'       => $r->name,
            'price'      => (int) $r->price,
            'facilities' => $r->facilities ?? [],
        ]);

        // Punya kamar, tetapi semuanya sudah terisi
        if ($property->rooms->isNotEmpty() && $rooms->isEmpty()) {
            return redirect()->route('detail', $property);
        }

        $selected = (int) $request->query('kamar');
        if (! $rooms->contains('id', $selected)) {
            $selected = $rooms->first()['id'] ?? null;
        }

        $hunian = [
            'id'       => $property->id,
            'name'     => $property->name,
            'type'     => $property->type,
            'location' => $property->location,
            'price'    => (int) $property->price,
            'image'    => $property->image ? Storage::url($property->image) : null,
        ];

        return view('pesan', compact('hunian', 'rooms', 'selected'));
    }

    // Simpan pesanan
    public function store(Request $request, Property $property)
    {
        abort_unless($property->active, 404);
        $hasRooms = $property->rooms()->exists();

        $data = $request->validate([
            'room_id' => [
                'nullable',
                Rule::requiredIf($hasRooms),
                Rule::exists('rooms', 'id')->where('property_id', $property->id)->where('status', 'Tersedia'),
            ],
            'duration_months' => 'required|in:1,3,6,12',
            'start_date'      => 'required|date|after_or_equal:today',
            'notes'           => 'nullable|string|max:200',
        ]);

        // Harga selalu diambil dari database, bukan dari browser
        $room   = $hasRooms ? Room::find($data['room_id']) : null;
        $price  = $room ? (int) $room->price : (int) $property->price;
        $months = (int) $data['duration_months'];

        $booking = Booking::create([
            'user_id'         => Auth::id(),
            'property_id'     => $property->id,
            'room_id'         => $room?->id,
            'duration_months' => $months,
            'start_date'      => $data['start_date'],
            'price_per_month' => $price,
            'total'           => $price * $months,
            'notes'           => $data['notes'] ?? null,
            'status'          => 'Menunggu Pembayaran',
        ]);

        return redirect()->route('pembayaran', $booking);
    }

    // Halaman pembayaran (Langkah 2), sementara masih sederhana
    public function payment(Booking $booking)
    {
        abort_if($booking->user_id !== Auth::id(), 403);
        $booking->load('property', 'room');

        return view('pembayaran', compact('booking'));
    }
}