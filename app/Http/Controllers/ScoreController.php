<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Support\Scoring;
use App\Models\Score;
use Illuminate\Support\Facades\Auth;

class ScoreController extends Controller
{
    // Submit new score
    public function store(Request $request)
    {
        $user = $request->user();
        $next = (int) Score::where('user_id', $user->id)->max('level') + 1;

        $data = $request->validate([
            // a level can be submitted once it's been reached: replays, or the next new one
            'level' => "required|integer|min:1|max:$next",
            'score' => 'required|integer|min:0',
        ]);
        if ($data['score'] > Scoring::max($data['level'])) {
            return response()->json(['message' => 'That score isn’t possible for this level.'], 422);
        }

        $score = Score::create([
            'user_id' => $user->id,
            'level' => $data['level'],
            'score' => $data['score'],
        ]);

        return response()->json([
            'message' => 'Score submitted successfully.',
            'data' => $score,
        ], 201);
    }

    public function index()
    {
        $scores = Score::where('user_id', Auth::id())->orderBy('created_at', 'desc')->get();

        return response()->json($scores);
    }

    // Get leaderboard with sum of scores for each player
    // Ranked by the sum of each player's best score per level, so replaying a
    // level can improve it but never adds a second copy.
    public function leaderboard()
    {
        $best = Score::selectRaw('user_id, level, MAX(score) as best')
            ->groupBy('user_id', 'level')
            ->get()
            ->groupBy('user_id');

        $users = User::whereIn('id', $best->keys())
            ->get(['id', 'username', 'avatar', 'country', 'coins'])
            ->keyBy('id');

        $rows = $best->map(fn ($levels, $userId) => [
            'user' => $users[$userId] ?? null,
            'total_score' => (int) $levels->sum('best'),
            'highest_level' => (int) $levels->max('level'),
        ])->filter(fn ($row) => $row['user'])->sortByDesc('total_score')->values();

        return response()->json($rows);
    }
}
