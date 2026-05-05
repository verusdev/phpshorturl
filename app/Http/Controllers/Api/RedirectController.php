<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Link;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Redirect', description: 'Short link redirect')]
class RedirectController extends Controller
{
    #[OA\Get(
        path: '/api/s/{code}',
        summary: 'Redirect to original URL',
        tags: ['Redirect'],
        parameters: [new OA\Parameter(name: 'code', in: 'path', required: true, schema: new OA\Schema(type: 'string'), description: 'Short code')],
        responses: [
            new OA\Response(response: 302, description: 'Redirect to original URL'),
            new OA\Response(response: 404, description: 'Link not found'),
            new OA\Response(response: 410, description: 'Link has expired'),
        ]
    )]
    public function redirect(string $code): RedirectResponse|JsonResponse
    {
        $link = Link::where('short_code', $code)->first();

        if (!$link) {
            return response()->json(['error' => 'Link not found'], 404);
        }

        if ($link->isExpired()) {
            return response()->json(['error' => 'Link has expired'], 410);
        }

        return redirect()->away($link->original_url);
    }
}
