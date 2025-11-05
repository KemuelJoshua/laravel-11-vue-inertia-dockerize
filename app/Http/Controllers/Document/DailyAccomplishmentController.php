<?php

namespace App\Http\Controllers\Document;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

use function Laravel\Prompts\error;

class DailyAccomplishmentController extends Controller
{
    public function index()
    {
        $accomplishments = DB::table('daily_accomplishment as da')
            ->leftJoin('users as u', 'da.user_id', '=', 'u.id')
            ->select('da.id', 'da.user_id', 'da.date', 'u.name as username')
            ->where('da.user_id', Auth::id())
            ->orderByDesc('da.date')
            ->get();

        return Inertia::render('daily-accomplishment/Index', [
            'accomplishments' => $accomplishments->map(fn($a) => [
                'id' => $a->id,
                'date' => $a->date,
                'user' => $a->username,
            ]),
        ]);
    }


    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'date' => 'required|date',
            'accomplishment' => 'required|string'
        ]);

        DB::beginTransaction();
        try {
            DB::table('daily_accomplishment')->insert([
                'user_id' => Auth::id(),
                'date' => $validatedData['date'],
                'content' => $validatedData['accomplishment'],
            ]);

            DB::commit();

            // Redirect back to index and pass a flash message
            return redirect()->route('daily-accomplishment-index')
                            ->with('success', 'Accomplishment logged!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['message' => $e->getMessage()]);
        }
    }

}
