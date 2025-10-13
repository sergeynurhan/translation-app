<?php

namespace App\Http\Controllers\Translate;

use App\Enums\Translation\SourceEnum;
use App\Models\Translation;
use Illuminate\Http\Request;
use App\Services\TranslateService;
use Illuminate\Contracts\View\View;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Translation\TranslateStoreRequest;
use App\Http\Requests\V1\Translation\TranslateUpdateRequest;
use Symfony\Component\HttpFoundation\RedirectResponse;

class TranslateController extends Controller
{
    public function __construct(
        private readonly TranslateService $translateService
    ) {}

    /**
     * Store a newly created resource in storage.
     */
    public function store(TranslateStoreRequest $request): RedirectResponse
    {
        $data = $request->validated();

        return redirect()->route('dashboard', [
            'translation_id' => $this->translateService->translate($request->user(), $data)
        ]);
    }

    /**
     * Show all the translations the user's has made
     *
     * @param Request $request
     * @return View
     */
    public function history(Request $request): View
    {
        return view('translation.history', [
            'translations' => Translation::where('user_id', $request->user()->id)
                ->orderByDesc('created_at')
                ->paginate(5)
        ]);
    }

    /**
     * Show the data for editing
     *
     * @param Translation $translation
     * @return View
     */
    public function edit(Translation $translation): View
    {
        return view('translation.edit', compact('translation'));
    }

    /**
     * Update the existing translation
     *
     * @param TranslateUpdateRequest $request
     * @param Translation $translation
     * @return void
     */
    public function update(TranslateUpdateRequest $request, Translation $translation): RedirectResponse
    {
        $data = $request->validated();
        $data['source'] = SourceEnum::HUMAN_EDITED;
        $data['usage_count'] = $translation->usage_count + 1;
        $data['is_approved'] = true;

        $translation->update($data);

        return redirect()->route('translation.history');
    }

    /**
     * Delete the given translation
     *
     * @param Translation $translation
     * @return void
     */
    public function destroy(Translation $translation): RedirectResponse
    {
        $translation->delete();

        return redirect()->route('translation.history');
    }

    /**
     * Get all trashed translations
     *
     * @param Request $request
     * @return void
     */
    public function deletedTranslations(Request $request): View
    {
        return view('translation.trashed', [
            'translations' => Translation::onlyTrashed()
                ->where('user_id', $request->user()->id)
                ->orderByDesc('deleted_at')
                ->paginate(5)
        ]);
    }

    /**
     * Force delete the given translation
     *
     * @param Translation $translation
     * @return RedirectResponse
     */
    public function forceDelete(Translation $translation): RedirectResponse
    {
        $translation->forceDelete();

        return redirect()->route('translation.trashed');
    }
}
