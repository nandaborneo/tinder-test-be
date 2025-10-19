<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Person;
use App\Models\PersonPhoto;
use App\Models\UserLike;
use App\Models\UserDislike;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use OpenApi\Annotations as OA;

/**
 * @OA\Info(title="Tinder-like API", version="1.0.0")
 */
class PeopleController extends Controller
{

    private function getUserId(Request $request): string
    {
        $headerUserId = $request->header('X-User-Id');
        if ($headerUserId) {
            return (string) $headerUserId;
        }
        // Fallback to hashed IP for anonymous user
        return sha1($request->ip() ?? 'anonymous');
    }

    /**
     * GET /api/people?page=n
     * Return paginated list of random profiles not liked/disliked by current user
     *
     * @OA\Get(
     *   path="/api/people",
     *   tags={"People"},
     *   summary="List recommended people",
     *   @OA\Parameter(name="page", in="query", description="Page number", @OA\Schema(type="integer", default=1)),
     *   @OA\Parameter(name="per_page", in="query", description="Items per page", @OA\Schema(type="integer", default=20)),
     *   @OA\Response(response=200, description="OK")
     * )
     */
    public function index(Request $request): JsonResponse
    {
        $userId = $this->getUserId($request);

        $likedIds = UserLike::where('user_id', $userId)->pluck('person_id');
        $dislikedIds = UserDislike::where('user_id', $userId)->pluck('person_id');

        $query = Person::query()
            ->whereNotIn('id', $likedIds)
            ->whereNotIn('id', $dislikedIds);

        $perPage = (int) ($request->query('per_page', 20));
        $people = $query->paginate($perPage);
        $people->load('photos');

        return response()->json([
            'data' => $people->items(),
            'current_page' => $people->currentPage(),
            'last_page' => $people->lastPage(),
        ]);
    }

    /**
     * POST /api/people/{id}/like
     *
     * @OA\Post(
     *   path="/api/people/{id}/like",
     *   tags={"People"},
     *   summary="Like a person",
     *   @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="string", format="uuid")),
     *   @OA\Response(response=200, description="Liked")
     * )
     */
    public function like(Request $request, string $id): JsonResponse
    {
        $userId = $this->getUserId($request);

        $person = Person::findOrFail($id);

        // Remove existing dislike if any
        UserDislike::where('user_id', $userId)->where('person_id', $id)->delete();

        // Prevent duplicate likes
        $existingLike = UserLike::where('user_id', $userId)->where('person_id', $id)->first();
        if ($existingLike) {
            return response()->json(['message' => 'Already liked'], 200);
        }

        DB::transaction(function () use ($userId, $id, $person) {
            UserLike::create([
                'user_id' => $userId,
                'person_id' => $id,
            ]);
            $person->increment('like_count');
        });

        return response()->json(['message' => 'Liked'], 200);
    }

    /**
     * POST /api/people/{id}/dislike
     *
     * @OA\Post(
     *   path="/api/people/{id}/dislike",
     *   tags={"People"},
     *   summary="Dislike a person",
     *   @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="string", format="uuid")),
     *   @OA\Response(response=200, description="Disliked")
     * )
     */
    public function dislike(Request $request, string $id): JsonResponse
    {
        $userId = $this->getUserId($request);

        $person = Person::findOrFail($id);

        $existingLike = UserLike::where('user_id', $userId)->where('person_id', $id)->first();
        DB::transaction(function () use ($existingLike, $person) {
            if ($existingLike) {
                $existingLike->delete();
                if ($person->like_count > 0) {
                    $person->decrement('like_count');
                }
            }
        });

        $existingDislike = UserDislike::where('user_id', $userId)->where('person_id', $id)->first();
        if (!$existingDislike) {
            UserDislike::create([
                'user_id' => $userId,
                'person_id' => $id,
            ]);
        }

        return response()->json(['message' => 'Disliked'], 200);
    }

    /**
     * GET /api/people/liked
     *
     * @OA\Get(
     *   path="/api/people/liked",
     *   tags={"People"},
     *   summary="List liked people",
     *   @OA\Parameter(name="per_page", in="query", description="Items per page", @OA\Schema(type="integer", default=20)),
     *   @OA\Response(response=200, description="OK")
     * )
     */
    public function liked(Request $request): JsonResponse
    {
        $userId = $this->getUserId($request);
        $perPage = (int) ($request->query('per_page', 20));

        $likedPersonIds = UserLike::where('user_id', $userId)->pluck('person_id');
        $people = Person::whereIn('id', $likedPersonIds)->paginate($perPage);
        $people->load('photos');

        return response()->json([
            'data' => $people->items(),
            'current_page' => $people->currentPage(),
            'last_page' => $people->lastPage(),
        ]);
    }
}
