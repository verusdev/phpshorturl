<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Link;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Links', description: 'Short link management')]
class LinkController extends Controller
{
    #[OA\Get(
        path: '/api/links',
        summary: 'List user links',
        tags: ['Links'],
        security: [['bearerAuth' => []]],
        responses: [
            new OA\Response(response: 200, description: 'Paginated list of links'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
        ]
    )]
    public function index(): JsonResponse
    {
        $links = auth('api')->user()->links()->latest()->paginate(20);

        return response()->json($links);
    }

    #[OA\Post(
        path: '/api/links',
        summary: 'Create a short link',
        tags: ['Links'],
        security: [['bearerAuth' => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['original_url'],
                properties: [
                    new OA\Property(property: 'original_url', type: 'string', format: 'url', example: 'https://example.com/very-long-url'),
                    new OA\Property(property: 'short_code', type: 'string', description: 'Custom alias (optional)', example: 'my-link'),
                    new OA\Property(property: 'expires_at', type: 'string', format: 'date-time', description: 'Expiration date (optional)', example: '2026-12-31T23:59:59Z'),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Link created', content: new OA\JsonContent(ref: '#/components/schemas/Link')),
            new OA\Response(response: 422, description: 'Validation error', content: new OA\JsonContent(ref: '#/components/schemas/ValidationError')),
            new OA\Response(response: 429, description: 'Rate limit exceeded (free plan: 30 req/min)'),
        ]
    )]
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'original_url' => 'required|url|max:2048',
            'short_code' => 'sometimes|string|max:100|alpha_dash|unique:links,short_code',
            'expires_at' => 'sometimes|date|after:now',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $shortCode = $request->short_code ?: $this->generateShortCode();

        $link = auth('api')->user()->links()->create([
            'original_url' => $request->original_url,
            'short_code' => $shortCode,
            'expires_at' => $request->expires_at,
        ]);

        $link->short_url = url('/api/s/' . $link->short_code);

        return response()->json($link, 201);
    }

    #[OA\Get(
        path: '/api/links/{id}',
        summary: 'Get link details',
        tags: ['Links'],
        security: [['bearerAuth' => []]],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [
            new OA\Response(response: 200, description: 'Link details', content: new OA\JsonContent(ref: '#/components/schemas/Link')),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Not found'),
        ]
    )]
    public function show(Link $link): JsonResponse
    {
        if ($link->user_id !== auth('api')->id()) {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        $link->short_url = url('/api/s/' . $link->short_code);

        return response()->json($link);
    }

    #[OA\Put(
        path: '/api/links/{id}',
        summary: 'Update a link',
        tags: ['Links'],
        security: [['bearerAuth' => []]],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'original_url', type: 'string', format: 'url'),
                    new OA\Property(property: 'short_code', type: 'string'),
                    new OA\Property(property: 'expires_at', type: 'string', format: 'date-time', nullable: true),
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: 'Link updated', content: new OA\JsonContent(ref: '#/components/schemas/Link')),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Not found'),
            new OA\Response(response: 422, description: 'Validation error', content: new OA\JsonContent(ref: '#/components/schemas/ValidationError')),
        ]
    )]
    public function update(Request $request, Link $link): JsonResponse
    {
        if ($link->user_id !== auth('api')->id()) {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        $validator = Validator::make($request->all(), [
            'original_url' => 'sometimes|url|max:2048',
            'short_code' => 'sometimes|string|max:100|alpha_dash|unique:links,short_code,' . $link->id,
            'expires_at' => 'sometimes|date|after:now|nullable',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $link->update($request->only(['original_url', 'short_code', 'expires_at']));
        $link->short_url = url('/api/s/' . $link->short_code);

        return response()->json($link);
    }

    #[OA\Delete(
        path: '/api/links/{id}',
        summary: 'Delete a link',
        tags: ['Links'],
        security: [['bearerAuth' => []]],
        parameters: [new OA\Parameter(name: 'id', in: 'path', required: true, schema: new OA\Schema(type: 'integer'))],
        responses: [
            new OA\Response(response: 200, description: 'Link deleted'),
            new OA\Response(response: 403, description: 'Forbidden'),
            new OA\Response(response: 404, description: 'Not found'),
        ]
    )]
    public function destroy(Link $link): JsonResponse
    {
        if ($link->user_id !== auth('api')->id()) {
            return response()->json(['error' => 'Forbidden'], 403);
        }

        $link->delete();

        return response()->json(['message' => 'Link deleted']);
    }

    protected function generateShortCode(int $length = 6): string
    {
        do {
            $code = Str::random($length);
        } while (Link::where('short_code', $code)->exists());

        return $code;
    }
}
