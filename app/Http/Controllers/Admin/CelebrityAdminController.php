<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Celebrity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CelebrityAdminController extends Controller
{
    public function index()
    {
        $celebrities = Celebrity::orderBy('elo_rating', 'desc')->paginate(20);
        return view('admin.celebrities.index', compact('celebrities'));
    }

    public function create()
    {
        return view('admin.celebrities.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:celebrities',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'elo_rating' => 'nullable|integer|min:100|max:3000',
        ]);

        $celebrity = new Celebrity();
        $celebrity->name = $request->name;
        $celebrity->elo_rating = $request->elo_rating ?? 1200;
        $celebrity->wins = 0;
        $celebrity->losses = 0;

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = Str::slug($request->name) . '-' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('celebrities', $filename, 'public');
            $celebrity->photo_url = Storage::url($path);
            $celebrity->photo_path = $path;
            $celebrity->photo_disk = 'public';
        }

        $celebrity->save();

        return redirect()->route('admin.celebrities.index')
            ->with('success', 'Знаменитість додано!');
    }

    public function edit($id)
    {
        $celebrity = Celebrity::findOrFail($id);
        return view('admin.celebrities.edit', compact('celebrity'));
    }

    public function update(Request $request, $id)
{
    $celebrity = Celebrity::findOrFail($id);

    $request->validate([
        'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        'elo_rating' => 'nullable|integer|min:100|max:3000',
        'wins' => 'nullable|integer|min:0',
        'losses' => 'nullable|integer|min:0',
    ]);

    $celebrity->name = $request->name;
    $celebrity->elo_rating = $request->elo_rating ?? $celebrity->elo_rating;
    $celebrity->wins = $request->wins ?? $celebrity->wins;
    $celebrity->losses = $request->losses ?? $celebrity->losses;

    if ($request->hasFile('photo')) {
       
        if ($celebrity->photo_path) {
            Storage::disk('public')->delete($celebrity->photo_path);
        }

        $file = $request->file('photo');
        $filename = Str::slug($request->name) . '-' . time() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('celebrities', $filename, 'public');
        $celebrity->photo_url = Storage::url($path);
        $celebrity->photo_path = $path;
        $celebrity->photo_disk = 'public';
    }

    $celebrity->save();

    return redirect()->route('admin.celebrities.index')
        ->with('success', 'Знаменитість оновлено!');
}

    public function destroy($id)
    {
        $celebrity = Celebrity::findOrFail($id);
        
        // Видаляємо фото
        if ($celebrity->photo_path) {
            Storage::disk('public')->delete($celebrity->photo_path);
        }

        $celebrity->delete();

        return redirect()->route('admin.celebrities.index')
            ->with('success', 'Знаменитість видалено!');
    }

    public function bulkUpload(Request $request)
    {
        $request->validate([
            'celebrities' => 'required|array',
            'celebrities.*.name' => 'required|string|max:255',
        ]);

        $created = [];
        foreach ($request->celebrities as $data) {
            $celebrity = Celebrity::create([
                'name' => $data['name'],
                'elo_rating' => $data['elo_rating'] ?? 1200,
                'wins' => 0,
                'losses' => 0,
            ]);
            $created[] = $celebrity;
        }

        return redirect()->route('admin.celebrities.index')
            ->with('success', 'Додано ' . count($created) . ' знаменитостей!');
    }
}