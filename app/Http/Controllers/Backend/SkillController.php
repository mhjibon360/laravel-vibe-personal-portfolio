<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSkillRequest;
use App\Http\Requests\UpdateSkillRequest;
use App\Models\Skill;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SkillController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $skills = Skill::query()->orderBy('skill_name')->paginate(10);

        return view('backend.pages.skill.index', compact('skills'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('backend.pages.skill.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSkillRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['status'] = $request->boolean('status');

        Skill::create($validated);

        return redirect()->route('skills.index')->with('toastr', [
            'type' => 'success',
            'title' => 'Success',
            'message' => 'Skill created successfully.',
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Skill $skill): View
    {
        return view('backend.pages.skill.show', compact('skill'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Skill $skill): View
    {
        return view('backend.pages.skill.edit', compact('skill'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSkillRequest $request, Skill $skill): RedirectResponse
    {
        $validated = $request->validated();
        $validated['status'] = $request->boolean('status');

        $skill->update($validated);

        return redirect()->route('skills.index')->with('toastr', [
            'type' => 'info',
            'title' => 'Info',
            'message' => 'Skill updated successfully.',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Skill $skill): RedirectResponse
    {
        $skill->delete();

        return redirect()->route('skills.index')->with('toastr', [
            'type' => 'warning',
            'title' => 'Warning',
            'message' => 'Skill deleted successfully.',
        ]);
    }
}
