<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Language;
use App\Models\LearningMaterial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class MaterialController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $materials = LearningMaterial::with('language')->latest()->paginate(12);

        return view('admin.materials.index', compact('materials'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $languages = Language::where('is_active', true)->orderBy('name')->get();

        return view('admin.materials.create', compact('languages'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'language_id' => ['required', 'exists:languages,id'],
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:Vocabulary,Grammar,Reading,Listening,Conversation,Pronunciation'],
            'level' => ['required', 'in:Beginner,Intermediate,Advanced'],
            'content' => ['required', 'string'],
            'sample_sentence' => ['nullable', 'string'],
            'translation' => ['nullable', 'string'],
            'audio_url' => ['nullable', 'url'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $validated['slug'] = Str::slug($validated['title']) . '-' . Str::random(5);
        $validated['created_by'] = Auth::id();
        $validated['is_published'] = $request->boolean('is_published');

        LearningMaterial::create($validated);

        return redirect()->route('admin.materials.index')->with('status', 'Materi berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(LearningMaterial $material)
    {
        $material->load('language');

        return view('admin.materials.show', compact('material'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(LearningMaterial $material)
    {
        $languages = Language::where('is_active', true)->orderBy('name')->get();

        return view('admin.materials.edit', compact('material', 'languages'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, LearningMaterial $material)
    {
        $validated = $request->validate([
            'language_id' => ['required', 'exists:languages,id'],
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:Vocabulary,Grammar,Reading,Listening,Conversation,Pronunciation'],
            'level' => ['required', 'in:Beginner,Intermediate,Advanced'],
            'content' => ['required', 'string'],
            'sample_sentence' => ['nullable', 'string'],
            'translation' => ['nullable', 'string'],
            'audio_url' => ['nullable', 'url'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $validated['slug'] = Str::slug($validated['title']) . '-' . $material->id;
        $validated['is_published'] = (bool) ($validated['is_published'] ?? false);

        $material->update($validated);

        return redirect()->route('admin.materials.index')->with('status', 'Materi berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(LearningMaterial $material)
    {
        $material->delete();

        return redirect()->route('admin.materials.index')->with('status', 'Materi berhasil dihapus.');
    }
}
