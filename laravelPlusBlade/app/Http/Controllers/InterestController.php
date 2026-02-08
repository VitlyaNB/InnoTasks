<?php

namespace App\Http\Controllers;

use App\Models\Interest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InterestController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $interests = Auth::user()->interests()->orderBy('created_at', 'desc')->get();

        return view('interests.index', compact('interests'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $interest = Auth::user()->interests()->create([
            'name' => $request->name,
        ]);

        return response()->json([
            'success' => true,
            'interest' => $interest
        ]);
    }

    public function update(Request $request, Interest $interest)
    {
        // Check if interest belongs to current user
        if ($interest->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $interest->update([
            'name' => $request->name,
        ]);

        return response()->json(['success' => true]);
    }

    public function destroy(Interest $interest)
    {
        // Check if interest belongs to current user
        if ($interest->user_id !== Auth::id()) {
            abort(403);
        }

        $interest->delete();

        return response()->json(['success' => true]);
    }

    public function getStats()
    {
        $user = Auth::user();
        $interests = $user->interests;

        $totalCount = $interests->count();
        $todayCount = $interests->where('created_at', '>=', today())->count();
        $monthCount = $interests->where('created_at', '>=', now()->startOfMonth())->count();

        return response()->json([
            'total' => $totalCount,
            'today' => $todayCount,
            'month' => $monthCount,
        ]);
    }

    public function getList()
    {
        $interests = Auth::user()->interests()->orderBy('created_at', 'desc')->get();

        return response()->json([
            'interests' => $interests
        ]);
    }
}
