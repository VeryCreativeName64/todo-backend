<?php

namespace App\Http\Controllers;

use App\Models\Action;
use Illuminate\Http\Request;

class ActionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $actions = Action::with('category')->get();

        return response()->json($actions);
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
            'kat_id' => 'required|integer|exists:categories:id',
            'tev_nev' => 'required|string|min:2|max:50',
            'allapot' => 'required|boolean',
        ]);

        $actions = Action::create($validated);

        return response()->json($actions, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Action $action)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Action $action)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Action $action, $id)
    {

        $actions = Action::find($id);

        if (!$action) {
            return response()->json(['message' => 'Nincs találat'], 404);
        }

        $validated = $request->validate([
            'kat_id' => 'required|integer|exists:categories:id',
            'tev_nev' => 'required|string|min:2|max:50',
            'allapot' => 'required|boolean',
        ]);

        $actions->update($validated);

        return response()->json($actions);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $actions = Action::find($id);

        if (!$actions) {
            return response()->json(['message' => 'Nincs találat'], 404);
        }

        $actions->delete();
        return response()->json(['message' => 'Sikeres törlés'], 200);
    }
}
