<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class SkillController extends Controller
{
    /**
     * Display a listing of skills.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Skill::query();

        // Filter by category
        if ($request->has('category')) {
            $query->where('category', $request->category);
        }

        // Filter by active status
        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        // Filter by minimum proficiency
        if ($request->has('min_proficiency')) {
            $query->where('proficiency_level', '>=', $request->min_proficiency);
        }

        // Search
        if ($request->has('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        // Pagination
        $perPage = $request->get('per_page', 15);
        $skills = $query->paginate($perPage);

        return response()->json($skills);
    }

    /**
     * Store a newly created skill.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:skills,name',
            'category' => 'required|string|in:Technical,Soft Skills,Management,Design,Communication',
            'proficiency_level' => 'nullable|integer|min:1|max:5',
            'is_active' => 'boolean',
            'description' => 'nullable|string',
            'tags' => 'nullable|array',
            'tags.*.tag' => 'required|string|max:50',
            'notes' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $skill = Skill::create($validator->validated());

        return response()->json([
            'message' => 'Skill created successfully',
            'data' => $skill
        ], 201);
    }

    /**
     * Display the specified skill.
     */
    public function show(string $id): JsonResponse
    {
        $skill = Skill::find($id);

        if (!$skill) {
            return response()->json([
                'message' => 'Skill not found'
            ], 404);
        }

        return response()->json([
            'data' => $skill
        ]);
    }

    /**
     * Update the specified skill.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        $skill = Skill::find($id);

        if (!$skill) {
            return response()->json([
                'message' => 'Skill not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255|unique:skills,name,' . $id,
            'category' => 'sometimes|string|in:Technical,Soft Skills,Management,Design,Communication',
            'proficiency_level' => 'nullable|integer|min:1|max:5',
            'is_active' => 'boolean',
            'description' => 'nullable|string',
            'tags' => 'nullable|array',
            'tags.*.tag' => 'required|string|max:50',
            'notes' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $skill->update($validator->validated());

        return response()->json([
            'message' => 'Skill updated successfully',
            'data' => $skill
        ]);
    }

    /**
     * Remove the specified skill.
     */
    public function destroy(string $id): JsonResponse
    {
        $skill = Skill::find($id);

        if (!$skill) {
            return response()->json([
                'message' => 'Skill not found'
            ], 404);
        }

        // Check if skill can be deleted (must be inactive)
        if ($skill->is_active) {
            return response()->json([
                'message' => 'Cannot delete an active skill. Please deactivate it first.'
            ], 403);
        }

        $skill->delete();

        return response()->json([
            'message' => 'Skill deleted successfully'
        ]);
    }

    /**
     * Archive a skill.
     */
    public function archive(string $id): JsonResponse
    {
        $skill = Skill::find($id);

        if (!$skill) {
            return response()->json([
                'message' => 'Skill not found'
            ], 404);
        }

        if ($skill->isArchived()) {
            return response()->json([
                'message' => 'Skill is already archived'
            ], 400);
        }

        $skill->archive();

        return response()->json([
            'message' => 'Skill archived successfully',
            'data' => $skill
        ]);
    }

    /**
     * Get skill statistics.
     */
    public function statistics(): JsonResponse
    {
        $stats = [
            'total_skills' => Skill::count(),
            'active_skills' => Skill::active()->count(),
            'inactive_skills' => Skill::inactive()->count(),
            'average_proficiency' => round(Skill::whereNotNull('proficiency_level')->avg('proficiency_level'), 2),
            'skills_by_category' => Skill::selectRaw('category, count(*) as count')
                ->groupBy('category')
                ->pluck('count', 'category'),
            'proficiency_distribution' => Skill::selectRaw('proficiency_level, count(*) as count')
                ->whereNotNull('proficiency_level')
                ->groupBy('proficiency_level')
                ->pluck('count', 'proficiency_level'),
        ];

        return response()->json([
            'data' => $stats
        ]);
    }
}
