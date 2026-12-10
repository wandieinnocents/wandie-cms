<?php

namespace App\Http\Controllers\BackEnd\Bookings;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;

class BookingController extends Controller
{
   public function get_all_booings(){

    $bookings = Booking::orderBy("created_at","desc")->get();
    $count_bookings = Booking::all()->count();

    //  return ($bookings);

        return view('backend.pages_backend.bookings_apartments.index', compact('bookings', 'count_bookings'));

   }

   public function delete_apartment_booking($id){
      // dd("afaf");
      $booking = Booking::findOrFail($id);
      $booking->delete();
      return redirect('/bookings')->with('messagedelete', 'Booking Deleted successfuly');
   }



   
}
