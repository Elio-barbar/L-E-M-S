<?php

namespace App\Http\Controllers\API\V1\Survey;

use App\Http\Controllers\Controller;
use App\Models\Survey;
use App\Models\SurveyResult;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class SurveyController extends Controller
{
    // ==================== SURVEYS ====================
    
    public function index(Request $request): JsonResponse
    {
        $query = Survey::with('results');

        if ($request->has('election_id')) {
            $query->where('election_id', $request->election_id);
        }

        if ($request->has('type')) {
            $query->where('survey_type', $request->type);
        }

        $surveys = $query->orderBy('conducted_date', 'desc')->get();
        return response()->json(['data' => $surveys, 'total' => $surveys->count()]);
    }

    public function show(string $id): JsonResponse
    {
        $survey = Survey::with(['election', 'results'])->findOrFail($id);
        return response()->json($survey);
    }

    public function store(Request $request): JsonResponse
    {
        Gate::authorize('manage-surveys');

        $validated = $request->validate([
            'election_id' => 'required|uuid|exists:election,election_id',
            'survey_type' => 'required|in:Opinion Poll,Exit Poll,Focus Group',
            'organization' => 'required|string|max:120',
            'conducted_date' => 'required|date',
            'sample_size' => 'nullable|integer|min:1',
            'methodology' => 'nullable|string',
            'margin_of_error' => 'nullable|numeric',
        ]);

        $survey = Survey::create($validated);

        return response()->json([
            'message' => 'Survey created successfully',
            'data' => $survey,
        ], 201);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        Gate::authorize('manage-surveys');

        $survey = Survey::findOrFail($id);

        $validated = $request->validate([
            'survey_type' => 'sometimes|in:Opinion Poll,Exit Poll,Focus Group',
            'organization' => 'sometimes|string|max:120',
            'conducted_date' => 'sometimes|date',
            'sample_size' => 'nullable|integer|min:1',
            'methodology' => 'nullable|string',
            'margin_of_error' => 'nullable|numeric',
        ]);

        $survey->update($validated);

        return response()->json([
            'message' => 'Survey updated successfully',
            'data' => $survey,
        ]);
    }

    public function destroy(string $id): JsonResponse
    {
        Gate::authorize('manage-surveys');

        $survey = Survey::findOrFail($id);
        $survey->delete();

        return response()->json(['message' => 'Survey deleted successfully']);
    }

    // ==================== SURVEY RESULTS ====================
    
    public function results(string $surveyId): JsonResponse
    {
        $survey = Survey::findOrFail($surveyId);
        $results = SurveyResult::where('survey_id', $surveyId)->get();

        return response()->json([
            'survey' => $survey,
            'results' => $results,
            'total_results' => $results->count(),
        ]);
    }

    public function storeResult(Request $request, string $surveyId): JsonResponse
    {
        Gate::authorize('manage-surveys');

        $survey = Survey::findOrFail($surveyId);

        $validated = $request->validate([
            'subject_type' => 'required|in:candidate,list,party',
            'subject_id' => 'required|uuid',
            'percentage_support' => 'required|numeric|min:0|max:100',
            'projected_votes' => 'nullable|integer|min:0',
        ]);

        $result = SurveyResult::create([
            'survey_id' => $surveyId,
            'subject_type' => $validated['subject_type'],
            'subject_id' => $validated['subject_id'],
            'percentage_support' => $validated['percentage_support'],
            'projected_votes' => $validated['projected_votes'] ?? null,
        ]);

        return response()->json([
            'message' => 'Survey result added successfully',
            'data' => $result,
        ], 201);
    }

    public function updateResult(Request $request, string $surveyId, string $resultId): JsonResponse
    {
        Gate::authorize('manage-surveys');

        $result = SurveyResult::where('survey_id', $surveyId)
            ->where('result_id', $resultId)
            ->firstOrFail();

        $validated = $request->validate([
            'percentage_support' => 'sometimes|numeric|min:0|max:100',
            'projected_votes' => 'nullable|integer|min:0',
        ]);

        $result->update($validated);

        return response()->json([
            'message' => 'Survey result updated successfully',
            'data' => $result,
        ]);
    }

    public function destroyResult(string $surveyId, string $resultId): JsonResponse
    {
        Gate::authorize('manage-surveys');

        $result = SurveyResult::where('survey_id', $surveyId)
            ->where('result_id', $resultId)
            ->firstOrFail();

        $result->delete();

        return response()->json(['message' => 'Survey result deleted successfully']);
    }
}
