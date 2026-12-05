<?php

namespace App\Http\Controllers\Boss;

use App\Http\Controllers\Controller;
use App\Models\Rule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RuleController extends Controller
{
    public function index(): View
    {
        return view('boss.rules.index', [
            'rules' => Rule::query()->orderBy('module')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:64', 'unique:rules,code', 'alpha_dash'],
            'name' => ['required', 'string', 'max:255'],
            'module' => ['nullable', 'string', 'max:64'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        Rule::query()->create([
            ...$data,
            'is_active' => true,
        ]);

        return back()->with('status', 'Regra criada.');
    }
}
