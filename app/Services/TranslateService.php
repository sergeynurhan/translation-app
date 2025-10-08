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
        $translation = Translation::where('source_text', $data['source_text'])
            ->where('source_language', $data['source_language'])
            ->where('target_language', $data['target_language']);

        if ($translation->exists()) {
            return $translation->first(['translated_text'])->translated_text;
        }

        $url = "https://lingva.ml/api/v1/{$data['source_language']}/{$data['target_language']}/{$data['source_text']}";
        $translatedText = Http::get($url)->json()['translation'];

        Translation::updateOrCreate([
            'source_text' => $data['source_text'],
            'source_language' => $data['source_language'],
            'target_language' => $data['target_language'],
            'translated_text' => $translatedText
        ], [
            'user_id' => $user->id,
            'source' => SourceEnum::HUMAN_EDITED,
            'is_approved' => true,
            'last_used_at' => now()
        ]);

        return $translatedText;
    }
}
