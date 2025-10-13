<?php

namespace App\Services;

use App\Enums\Translation\SourceEnum;
use App\Models\Translation;
use App\Models\User;
use Illuminate\Support\Facades\Http;

class TranslateService
{
    /**
     * Translate the incoming text
     *
     * @param array $data
     * @return string
     */
    public function translate(User $user, array $data): string
    {
        // TODO Implement caching strategies and rewrite the core logic if needed

        $translation = Translation::where('is_approved', true)
            ->where('source_text', strtolower($data['source_text']))
            ->where('source_language', $data['source_language'])
            ->where('target_language', $data['target_language']);

        if ($translation->exists()) {
            return $translation->first(['id'])->id;
        }

        try {
            $url = "https://lingva.ml/api/v1/{$data['source_language']}/{$data['target_language']}/{$data['source_text']}";
        } catch (\Exception $e) {}

        $translatedText = Http::get($url)->json()['translation'];

        $translation = Translation::updateOrCreate([
            'source_text' => strtolower($data['source_text']),
            'source_language' => $data['source_language'],
            'target_language' => $data['target_language'],
            'translated_text' => strtolower($translatedText)
        ], [
            'user_id' => $user->id,
            'source' => SourceEnum::GOOGLE_API,
            'last_used_at' => now()
        ]);

        return $translation->id;
    }
}
