<?php

namespace App\Http\Controllers;

use App\Models\AiConversationSession;
use App\Models\AiConversationMessage;
use App\Models\Language;
use App\Services\GeminiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AiAssistantController extends Controller
{
    // ─── Page ────────────────────────────────────────────────────────────────

    public function index(Request $request)
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return redirect()->route('materials.index')
                ->with('info', 'Admin users access materials directly.');
        }

        $languages = Language::where('is_active', true)->orderBy('id')->get();
        $sessions  = AiConversationSession::where('user_id', Auth::id())
            ->with('language')
            ->latest('updated_at')
            ->limit(20)
            ->get();

        // Bahasa dari tautan (?bahasa=ja), atau bahasa yang sedang dipelajari
        $language = $languages->firstWhere('code', $request->query('bahasa'))
            ?? $languages->firstWhere('id', $user->activePreference()?->language_id)
            ?? $languages->first();

        return view('ai.index', compact('languages', 'sessions', 'language'));
    }

    // ─── Session CRUD ─────────────────────────────────────────────────────────

    /**
     * Create a new conversation session.
     * POST /ai/sessions
     */
    public function newSession(Request $request)
    {
        if (Auth::user()->isAdmin()) {
            return response()->json(['error' => 'Admin tidak bisa menggunakan fitur chat AI.'], 403);
        }

        $validated = $request->validate([
            'mode'        => ['required', 'in:AI Conversation,Grammar Correction,AI Writing Correction,AI Roleplay'],
            'language_id' => ['nullable', 'exists:languages,id'],
        ]);

        $session = AiConversationSession::create([
            'user_id'     => Auth::id(),
            'language_id' => $validated['language_id'] ?? null,
            'mode'        => $validated['mode'],
            'title'       => null,
        ]);

        return response()->json([
            'session' => [
                'id'          => $session->id,
                'mode'        => $session->mode,
                'language_id' => $session->language_id,
                'title'       => $session->title ?? 'Percakapan Baru',
                'created_at'  => $session->created_at->toISOString(),
            ],
        ]);
    }

    /**
     * Load all messages in a session.
     * GET /ai/sessions/{session}
     */
    public function loadSession(AiConversationSession $session)
    {
        $this->authorizeSession($session);

        $messages = $session->messages()->get()->map(fn ($m) => [
            'id'         => $m->id,
            'role'       => $m->role,
            'content'    => $m->content,
            'created_at' => $m->created_at->toISOString(),
        ]);

        return response()->json([
            'session'  => [
                'id'          => $session->id,
                'mode'        => $session->mode,
                'language_id' => $session->language_id,
                'title'       => $session->title ?? 'Percakapan Baru',
            ],
            'messages' => $messages,
        ]);
    }

    /**
     * Send a message and get an AI reply (multi-turn).
     * POST /ai/sessions/{session}/message
     */
    public function sendMessage(Request $request, AiConversationSession $session, GeminiService $gemini)
    {
        if (Auth::user()->isAdmin()) {
            return response()->json(['error' => 'Admin tidak bisa menggunakan fitur chat AI.'], 403);
        }

        $this->authorizeSession($session);

        $validated = $request->validate([
            'message' => ['required', 'string', 'min:1', 'max:4000'],
        ]);

        $userMessage = $validated['message'];

        // Set title from first message
        if (! $session->title) {
            $session->title = AiConversationSession::generateTitle($userMessage);
            $session->save();
        }

        // Store user message
        AiConversationMessage::create([
            'session_id' => $session->id,
            'role'       => 'user',
            'content'    => $userMessage,
        ]);

        // Build history for Gemini (all messages BEFORE this new one)
        $history = $session->getGeminiHistory(10);
        // Remove the last item from history since we just added it above
        // (getGeminiHistory reads from DB, so it now includes the user msg we just stored)
        // We pass history WITHOUT the last user message: Gemini will receive it as prompt
        array_pop($history);

        // Call Gemini with multi-turn context
        $aiText = $gemini->generateWithHistory(
            mode:       $session->mode,
            prompt:     $userMessage,
            languageId: $session->language_id,
            history:    $history,
        );

        // Avoid persisting API error strings into conversation history
        if (str_starts_with($aiText, 'Error:') || str_starts_with($aiText, 'Gemini API key belum dikonfigurasi')) {
            return response()->json(['error' => $aiText], 502);
        }

        $now = now();

        // Store AI response
        AiConversationMessage::create([
            'session_id' => $session->id,
            'role'       => 'assistant',
            'content'    => $aiText,
        ]);

        // Update session timestamp so it floats to top of sidebar
        $session->touch();

        // Log activity
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->activityLogs()->create([
            'action'   => 'Used AI Assistant',
            'metadata' => ['mode' => $session->mode, 'session_id' => $session->id],
        ]);
        $user->updateDailyStreak();

        return response()->json([
            'message' => [
                'role'       => 'assistant',
                'content'    => $aiText,
                'created_at' => $now->toISOString(),
            ],
            'session_title' => $session->title,
        ]);
    }

    /**
     * Delete a session and all its messages.
     * DELETE /ai/sessions/{session}
     */
    public function deleteSession(AiConversationSession $session)
    {
        $this->authorizeSession($session);
        $session->delete();

        return response()->json(['success' => true]);
    }

    // ─── Helpers ──────────────────────────────────────────────────────────────

    private function authorizeSession(AiConversationSession $session): void
    {
        abort_if($session->user_id !== Auth::id(), 403, 'Unauthorized');
    }
}
