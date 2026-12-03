<?php

namespace App\Http\Controllers;

use App\Models\Branches;

class BranchController extends Controller
{
    public function index()
    {
        $branches = Branches::with('company')->get();

        return view('branches.index', compact('branches'));
    }

    public function show(Branches $branch)
    {
        $branch->load('company', 'vacancies');

        return view('branches.show', compact('branch'));
    }
}