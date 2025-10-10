<?php

namespace App\Http\Controllers\Api\V1;

use App\Services\TranslateService;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Translation\TranslateStoreRequest;
use Symfony\Component\HttpFoundation\Response;

class TranslateInfoController extends Controller
{
    /**
     * @param TranslateService $translateService
     */
    public function __construct(
        private readonly TranslateService $translateService
    ) {}


    public function translate(TranslateStoreRequest $request): Response
    {
        $data = $request->validated();

        return response()->json(
            ['translated_text' => $this->translateService->translate($request->user('sanctum'), $data)]
        );
    }
}
