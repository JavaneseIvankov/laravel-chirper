<?php

namespace App\Http\Controllers;

use App\Models\Chirp;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChirpController extends Controller
{
   /**
    * Display a listing of the resource.
    */
   public function index()
   {
      $chirps = Chirp::with('user')
         ->latest()
         ->take(50)
         ->get();

      return view('home', ['chirps' => $chirps]);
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
      $validated = $request->validate([
         'message' => 'required|string|max:255'
      ], [
         'message.required' => 'Please write something to chirp!',
         'message.max' => 'Chirp must be less than 255 characters!',
      ]);

      Auth::user()->chirps()->create($validated);

      return redirect('/')->with('success', 'Chirp created!');
   }

   /**
    * Display the specified resource.
    */
   public function show(string $id)
   {
      //
   }

   /**
    * Show the form for editing the specified resource.
    */
   public function edit(Chirp $chirp)
   {
      try {
         $this->authorize('update', $chirp);
      } catch (AuthorizationException $e) {
         return redirect('/')->with('error', 'You are not authorized to edit this chirp!');
      }

      return view('chirps.edit', compact('chirp'));
   }

   /**
    * Update the specified resource in storage.
    */
   public function update(Request $request, Chirp $chirp)
   {
      $this->authorize('update', $chirp);

      $validated = $request->validate([
         'message' => 'required|string|max:255'
      ]);

      $chirp->update($validated);
      return redirect('/')->with('success', 'Chirp updated!');
   }

   /**
    * Remove the specified resource from storage.
    */
   public function destroy(Chirp $chirp)
   {
      try {
         $this->authorize('update', $chirp);
      } catch (AuthorizationException $e) {
         return redirect('/')->with('error', 'You are not authorized to edit this chirp!');
      }

      $chirp->delete();
      return redirect('/')->with('success', 'Chirp deleted!');
   }
}
