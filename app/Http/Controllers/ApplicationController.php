<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;-

class ApplicationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $applications = auth()->user()->applications;

        return view('applications.index', compact('applications'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('applications.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request = Application::create([
            'user_id' => auth()->id(),
            'title' => $request['title'],
            'start_date' => $request['start_date'],
            'payment_method' => $request['payment_method'],
            'status' => 'Новая',
        ]);

        return redirect('/applications')->with('success', 'Заявка успешно создана!');
    }

    /**
     * Display the specified resource.
     */
    public function review(Request $request, $id)
    {
        $application = Application::find($id);

        $application->update([
            'review' => $request->review,
        ]);

        return back()->with('success', 'Отзыв добавлен');

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
