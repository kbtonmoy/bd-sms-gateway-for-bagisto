<?php

namespace Webkul\Textify\Http\Controllers\Admin;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Webkul\Textify\Services\TextifyManager;

class TextifyController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(
        protected TextifyManager $textifyManager
    ) {}

    /**
     * Send a test SMS using the currently saved configuration.
     */
    public function test(Request $request): JsonResponse
    {
        $this->validate($request, [
            'to' => 'required|string|max:20',
            'message' => 'required|string|max:1000',
        ]);

        if (! $this->textifyManager->isEnabled()) {
            return new JsonResponse([
                'message' => trans('textify::app.admin.configuration.test.disabled'),
            ], 422);
        }

        $result = $this->textifyManager->sendTest(
            $request->input('to'),
            $request->input('message')
        );

        if (! $result['success']) {
            return new JsonResponse([
                'message' => trans('textify::app.admin.configuration.test.failed', [
                    'error' => $result['message'] ?: trans('textify::app.admin.configuration.test.unknown-error'),
                ]),
            ], 422);
        }

        return new JsonResponse([
            'message' => trans('textify::app.admin.configuration.test.success'),
        ]);
    }
}
