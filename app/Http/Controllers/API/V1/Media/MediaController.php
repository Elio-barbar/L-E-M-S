<?php

namespace App\Http\Controllers\API\V1\Media;

use App\Http\Controllers\Controller;
use App\Models\MediaReport;
use App\Models\MediaTag;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;

class MediaController extends Controller
{
    /**
     * Get available media endpoints
     */
    public function index(): JsonResponse
    {
        return response()->json([
            'message' => 'Media API',
            'endpoints' => [
                'reports' => [
                    'GET /api/v1/media/reports' => 'List all media reports',
                    'GET /api/v1/media/reports/{id}' => 'Get specific media report',
                    'POST /api/v1/media/reports' => 'Create media report (auth required)',
                    'PUT /api/v1/media/reports/{id}' => 'Update media report (auth required)',
                    'DELETE /api/v1/media/reports/{id}' => 'Delete media report (auth required)',
                ],
                'tags' => [
                    'GET /api/v1/media/tags' => 'List all media tags',
                    'POST /api/v1/media/tags' => 'Create media tag (auth required)',
                    'PUT /api/v1/media/tags/{id}' => 'Update media tag (auth required)',
                    'DELETE /api/v1/media/tags/{id}' => 'Delete media tag (auth required)',
                ],
            ],
        ]);
    }
    
    // ==================== MEDIA REPORTS ====================
    
    public function indexReports(Request $request): JsonResponse
    {
        $query = MediaReport::with('tags');

        if ($request->has('type')) {
            $query->where('media_type', $request->type);
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('outlet_name', 'like', "%{$search}%");
            });
        }

        $reports = $query->orderBy('published_date', 'desc')->get();
        return response()->json(['data' => $reports, 'total' => $reports->count()]);
    }

    public function showReport(string $id): JsonResponse
    {
        $report = MediaReport::with('tags')->findOrFail($id);
        return response()->json($report);
    }

    public function storeReport(Request $request): JsonResponse
    {
        Gate::authorize('manage-media');

        $validated = $request->validate([
            'media_type' => 'required|in:Article,Video,Interview,Press Release,Social Media',
            'title' => 'required|string|max:255',
            'outlet_name' => 'required|string|max:120',
            'published_date' => 'required|date',
            'url' => 'nullable|url|max:500',
            'content_summary' => 'nullable|string',
            'sentiment' => 'nullable|in:Positive,Negative,Neutral',
            'tags' => 'nullable|array',
            'tags.*' => 'uuid|exists:media_tag,tag_id',
        ]);

        try {
            DB::beginTransaction();

            $tags = $validated['tags'] ?? [];
            unset($validated['tags']);

            $report = MediaReport::create($validated);

            if (!empty($tags)) {
                $report->tags()->attach($tags);
            }

            DB::commit();

            return response()->json([
                'message' => 'Media report created successfully',
                'data' => $report->load('tags'),
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to create media report',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function updateReport(Request $request, string $id): JsonResponse
    {
        Gate::authorize('manage-media');

        $report = MediaReport::findOrFail($id);

        $validated = $request->validate([
            'media_type' => 'sometimes|in:Article,Video,Interview,Press Release,Social Media',
            'title' => 'sometimes|string|max:255',
            'outlet_name' => 'sometimes|string|max:120',
            'published_date' => 'sometimes|date',
            'url' => 'nullable|url|max:500',
            'content_summary' => 'nullable|string',
            'sentiment' => 'nullable|in:Positive,Negative,Neutral',
            'tags' => 'sometimes|array',
            'tags.*' => 'uuid|exists:media_tag,tag_id',
        ]);

        try {
            DB::beginTransaction();

            if (isset($validated['tags'])) {
                $tags = $validated['tags'];
                unset($validated['tags']);
                $report->tags()->sync($tags);
            }

            $report->update($validated);

            DB::commit();

            return response()->json([
                'message' => 'Media report updated successfully',
                'data' => $report->fresh('tags'),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Failed to update media report',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function destroyReport(string $id): JsonResponse
    {
        Gate::authorize('manage-media');

        $report = MediaReport::findOrFail($id);
        $report->delete();

        return response()->json(['message' => 'Media report deleted successfully']);
    }

    // ==================== TAGS ====================
    
    public function indexTags(): JsonResponse
    {
        $tags = MediaTag::with('reports')->get();
        return response()->json(['data' => $tags, 'total' => $tags->count()]);
    }

    public function storeTag(Request $request): JsonResponse
    {
        Gate::authorize('manage-media');

        $validated = $request->validate([
            'name' => 'required|string|max:50|unique:media_tag,name',
            'description' => 'nullable|string|max:255',
        ]);

        $tag = MediaTag::create($validated);

        return response()->json([
            'message' => 'Tag created successfully',
            'data' => $tag,
        ], 201);
    }

    public function updateTag(Request $request, string $id): JsonResponse
    {
        Gate::authorize('manage-media');

        $tag = MediaTag::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:50|unique:media_tag,name,' . $id . ',tag_id',
            'description' => 'nullable|string|max:255',
        ]);

        $tag->update($validated);

        return response()->json([
            'message' => 'Tag updated successfully',
            'data' => $tag,
        ]);
    }

    public function destroyTag(string $id): JsonResponse
    {
        Gate::authorize('manage-media');

        $tag = MediaTag::findOrFail($id);
        $tag->delete();

        return response()->json(['message' => 'Tag deleted successfully']);
    }
}
