<?php

namespace App\Http\Controllers;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\MailDynamic;


class BookingController extends Controller
{
    // ____________USER______________
    public function store(Request $request)
    {
        $request->validate([
            'package_name' => 'required|string',
            'username'     => 'required|string|max:255',
            'phone'        => 'required|string|max:20',
            'email'        => 'required|email',
            'no_of_rooms'  => 'required|integer|min:1',
            'check_in'     => 'required|date',
            'check_out'    => 'required|date|after:check_in',
        ]);

        //Check availability
        $bookedRooms = Booking::where('package_name', $request->package_name)
            ->where(function ($query) use ($request) {
                $query->whereBetween('check_in', [$request->check_in, $request->check_out])
                    ->orWhereBetween('check_out', [$request->check_in, $request->check_out])
                    ->orWhere(function ($q) use ($request) {
                        $q->where('check_in', '<=', $request->check_in)
                            ->where('check_out', '>=', $request->check_out);
                    });
            })
            ->sum('no_of_rooms');

        // Max capacity
        $maxRooms = 20;

        if (($bookedRooms + $request->no_of_rooms) > $maxRooms) {
            return redirect()->back()->with(
                'error',
                'Sorry, this package is unavailable for the selected dates. Please try different dates or choose another package.'
            );
        }

        Booking::create($request->only([
            'package_name',
            'username',
            'phone',
            'email',
            'no_of_rooms',
            'check_in',
            'check_out',
        ]));

        return redirect()->route('packages')->with(
            'success',
            'Request Sent Successfully. Check your email for updates.'
        );
    }


    // ______________ADMIN_______________
    public function index()
    {
        $bookings = Booking::latest()->get();
        return view('admin.booking.booking_request', compact('bookings'));
    }


    public function approve($id)
    {
        $booking = Booking::findOrFail($id);

        $subject = "Booking Confirmed";

        $message = "Dear {$booking->username},Your booking is confirmed for the Package {$booking->package_name}.       
        Regards from,
        Green Valley Resorts";

        Mail::to($booking->email)->send(new MailDynamic($message,$subject));
        DB::table('confirmed_bookings')->insert([
        'package_name' => $booking->package_name,
        'username' => $booking->username,
        'phone' => $booking->phone,
        'email' => $booking->email,
        'no_of_rooms' => $booking->no_of_rooms,
        'check_in' => $booking->check_in,
        'check_out' => $booking->check_out,
        'created_at' => now(),
        'updated_at' => now(),
        ]);

         $booking->delete();

        return redirect()->back()->with('success', 'Booking Confirmed');
    }
    

    public function confirmedBookings()
    {
        $confirmed = DB::table('confirmed_bookings')->get();
        return view('admin.booking.confirmed_bookings', compact('confirmed'));
    }    
} 
