<?php

namespace App\Http\Controllers\Boss;

use App\Http\Controllers\Controller;
use App\Models\Position;
use App\Models\Rule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PositionController extends Controller
{
    public function index(): View
    {
        return view('boss.positions.index', [
            'positions' => Position::query()->with('rules')->orderBy('name')->get(),
            'rules' => Rule::query()->active()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:64', 'unique:positions,code', 'alpha_dash'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'rule_ids' => ['nullable', 'array'],
            'rule_ids.*' => ['integer', 'exists:rules,id'],
        ]);

        $position = Position::query()->create([
            'code' => $data['code'],
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'is_active' => true,
        ]);

        $position->rules()->sync($data['rule_ids'] ?? []);

        return back()->with('status', 'Posição criada.');
    }

    public function update(Request $request, Position $position): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
            'rule_ids' => ['nullable', 'array'],
            'rule_ids.*' => ['integer', 'exists:rules,id'],
        ]);

        $position->update([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'is_active' => $request->boolean('is_active', $position->is_active),
        ]);

        $position->rules()->sync($data['rule_ids'] ?? []);

        return back()->with('status', 'Posição atualizada.');
    }
}
