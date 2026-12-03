<?php

namespace App\Http\Controllers;

use App\Models\Companies;

class CompanyController extends Controller
{
    public function index()
    {
        $companies = Companies::all();

        return view('companies.index', compact('companies'));
    }

    public function show(Companies $company)
    {
        $company->load('branches.vacancies');

        return view('companies.show', compact('company'));
    }
}