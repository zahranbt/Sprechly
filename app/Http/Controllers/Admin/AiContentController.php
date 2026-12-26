<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AiConversation;
use Illuminate\Http\Request;

class AiContentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $conversations = AiConversation::with(['user', 'language'])->latest()->paginate(15);

        return view('admin.ai-contents.index', compact('conversations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        abort(404);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        abort(404);
    }

    /**
     * Display the specified resource.
     */
    public function show(AiConversation $aiContent)
    {
        return view('admin.ai-contents.show', ['conversation' => $aiContent]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AiConversation $aiContent)
    {
        return view('admin.ai-contents.edit', ['conversation' => $aiContent]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AiConversation $aiContent)
    {
        $validated = $request->validate([
            'response' => ['required', 'string'],
        ]);

        $aiContent->update($validated);

        return redirect()->route('admin.ai-contents.index')->with('status', 'Konten AI berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AiConversation $aiContent)
    {
        $aiContent->delete();

        return redirect()->route('admin.ai-contents.index')->with('status', 'Konten AI berhasil dihapus.');
    }
}
