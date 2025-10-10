<?php

namespace App\Http\Controllers\Api\V1;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\V1\Translation\TranslateUpdateRequest;
use App\Models\Translation;

class TranslateCrudController extends Controller
{
    /**
     * Update the incoming translation
     *
     * @param TranslateUpdateRequest $request
     * @param Translation $translation
     * @return Response
     */
    public function update(TranslateUpdateRequest $request, Translation $translation): Response
    {
        $data = $request->validated();
        $data['is_approved'] = true;
        $data['usage_count'] = $translation->usage_count + 1;
        $data['last_used_at'] = now();

        $translation->update($data);

        return response()->json(
            ['message' => ''],
            Response::HTTP_OK
        );
    }
}
