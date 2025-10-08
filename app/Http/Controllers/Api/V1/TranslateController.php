<?php

namespace App\Http\Controllers\Api\V1;

use Illuminate\Http\Request;
use App\Services\TranslateService;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\TranslateStoreRequest;

class TranslateController extends Controller
{
    /**
     * @param TranslateService $translateService
     */
    public function __construct(
        private readonly TranslateService $translateService
    ) {}


    public function translate(TranslateStoreRequest $request)
    {
        $data = $request->validated();

        return response()->json(
            ['translated_text' => $this->translateService->translate($request->user('sanctum'), $data)]
        );
    }
}
