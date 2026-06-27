<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use Illuminate\Http\Request;

class MedicineController extends Controller
{

    // ---------------Index method list + search ----------------------------
    public function index(Request $request)
    {
        $search = $request->search;

        if ($search) {
            $medicines = Medicine::where('name', 'LIKE', $search . '%')
                ->orWhere('name', $search)
                ->get();
        } else {
            $medicines = Medicine::all();
        }

        return view('index', compact('medicines', 'search'));
    }
    // ---------------create method form open ----------------------------
    function create()
    {
        return view('create');
    }

    // ---------------store method form  ----------------------------
    public function store(Request $request)
    {
        Medicine::create($request->all());
        return redirect()->route('index');
    }

    // ---------------edit method form change ----------------------------
    public function edit($id)
    {
        $medicines = Medicine::find($id);
        return view('edit', ['medicines' => $medicines]);
    }

    // ---------------update method validate means name price etc requried  ----------------------------
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string',
            'quantity' => 'required|numeric',
            'price' => 'required|numeric',
        ]);

        $medicines = Medicine::find($id);
        $medicines->update($request->all());

        return redirect()->route('edit', $id)
            ->with('success', 'Successfully edited');
    }

    // ---------------deleted method  ----------------------------
    public function destroy($id)
    {
        $medicine = Medicine::findOrFail($id);
        $medicine->delete();

        return redirect()->route('index')
            ->with('success', 'Successfully deleted');
    }
}
