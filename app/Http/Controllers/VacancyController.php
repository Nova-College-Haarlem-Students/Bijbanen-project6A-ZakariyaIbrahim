<?php

namespace App\Http\Controllers;

use App\Models\Vacancies;
use App\Models\Branches;
use Illuminate\Http\Request;

class VacancyController extends Controller
{
    public function index(Request $request)
    {
        $query = Vacancies::with('branch.company');

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }

        $vacancies = $query->get();
        $branches = Branches::all();

        return view('vacancies.index', compact('vacancies', 'branches'));
    }

    public function create()
    {
        $branches = Branches::all();
        return view('vacancies.create', compact('branches'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required',
            'description' => 'required',
            'hours_per_week' => 'required',
            'branch_id' => 'required',
            'min_age' => 'required',
            'hourly_pay' => 'required',
        ]);
        Vacancies::create($validated);
        return redirect()->route('vacancies.index');
    }

    public function show(Vacancies $vacancy)
    {
        return view('vacancies.show', compact('vacancy'));
    }

    public function edit(Vacancies $vacancy)
    {
        $branches = Branches::all();
        return view('vacancies.edit', compact('vacancy', 'branches'));
    }

    public function update(Request $request, Vacancies $vacancy)
    {
        $validated = $request->validate([
            'title' => 'required',
            'description' => 'required',
            'hours_per_week' => 'required',
            'branch_id' => 'required',
            'min_age' => 'required',
            'hourly_pay' => 'required',
        ]);
        $vacancy->update($validated);
        return redirect()->route('vacancies.index');
    }

    public function destroy(Vacancies $vacancy)
    {
        $vacancy->delete();
        return redirect()->route('vacancies.index')->with('success', 'Vacature verwijderd!');
    }
}