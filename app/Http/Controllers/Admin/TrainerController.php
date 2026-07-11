<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// use App\Requests\TrainerRequest;
use Illuminate\Support\Facades\Storage;
use App\Models\Trainer;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\TrainerRequest;
class TrainerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

    $search = request()->search;
    $trainers = Trainer::with('user')
        ->when($search, function ($query) use ($search) {
            $query->whereHas('user', function ($q) use ($search) {

                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        })
        ->latest()
        ->paginate(10)
        ->withQueryString();

        return view('admin.trainers.index', compact('trainers', 'search'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.trainers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TrainerRequest $request)
    {
        
        DB::beginTransaction();

        try {
            // Create a new user
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => Hash::make($request->password),
                'role' => 'trainer',
            ]);

            // Create a new trainer associated with the user
            Trainer::create([
                'user_id' => $user->id,
                'specialization' => $request->specialization,
                'experience' => $request->experience,
               
            ]);

            DB::commit();

            return redirect()->route('trainers.index')->with('success', 'Trainer created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            // return redirect()->back()->with('error', 'An error occurred while creating the trainer.');
             dd($e->getMessage());
        }
        
    }

    /**
     * Display the specified resource.
     */
    public function show(Trainer $trainer)
    {
        $trainer->load('user');
        return view('admin.trainers.show', compact('trainer'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Trainer $trainer)
    {
        $trainer->load('user');
        return view('admin.trainers.edit', compact('trainer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TrainerRequest $request, Trainer $trainer)
    {
        DB::transaction(function() use ($request, $trainer) {
            // Update the associated user
            $trainer->user->update([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'status' => $request->status,
        
            ]);

            // Update the trainer details
            $trainer->update([
                'specialization' => $request->specialization,
                'experience' => $request->experience,
            ]);
        });

        return redirect()->route('trainers.index')->with('success', 'Trainer updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Trainer $trainer)
    {
        DB::transaction(function() use ($trainer) {
            // Delete the associated user
            $trainer->user->delete();

            // Delete the trainer
            $trainer->delete();
        });

        return redirect()->route('trainers.index')->with('success', 'Trainer deleted successfully.');
    }
}
