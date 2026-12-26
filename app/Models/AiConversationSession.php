<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AiConversationSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'language_id',
        'mode',
        'title',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function language()
    {
        return $this->belongsTo(Language::class);
    }

    public function messages()
    {
        return $this->hasMany(AiConversationMessage::class, 'session_id')->orderBy('created_at');
    }

    /**
     * Generate a concise title from the first user message.
     */
    public static function generateTitle(string $firstMessage): string
    {
        return \Illuminate\Support\Str::limit(trim($firstMessage), 60, '...');
    }

    /**
     * Build Gemini-compatible history array from stored messages.
     * Only returns the last N exchanges to keep token usage manageable.
     */
    public function getGeminiHistory(int $limit = 10): array
    {
        $messages = $this->messages()
            ->latest('created_at')
            ->limit($limit * 2)
            ->get()
            ->reverse()
            ->values();

        return $messages->map(function ($msg) {
            return [
                'role'  => $msg->role === 'assistant' ? 'model' : 'user',
                'parts' => [['text' => $msg->content]],
            ];
        })->toArray();
    }
}
