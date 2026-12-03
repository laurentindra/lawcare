<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\SavedItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SavedItemController extends Controller
{
    public function index(Request $request)
    {
        $query = SavedItem::where('user_id', Auth::id());

        if ($request->filled('type') && $request->type !== 'all') {
            $query->where('item_type', $request->type);
        }

        $items = $query->latest()->get();

        return view('client.saved.index', compact('items'));
    }

    public function toggle(Request $request)
    {
        $data = $request->validate([
            'item_type' => 'required|in:lawyer,library,news,case,ai_summary',
            'item_id'   => 'required|integer',
            'title'     => 'required|string|max:200',
            'subtitle'  => 'nullable|string|max:200',
            'url'       => 'nullable|string|max:255',
        ]);

        $existing = SavedItem::where('user_id', Auth::id())
            ->where('item_type', $data['item_type'])
            ->where('item_id', $data['item_id'])
            ->first();

        if ($existing) {
            $existing->delete();
            return back()->with('success', 'Item dihapus dari Saved Items.');
        }

        SavedItem::create([
            'user_id' => Auth::id(),
            ...$data,
        ]);

        return back()->with('success', 'Item berhasil disimpan ke Saved Items.');
    }

    public function update(Request $request, SavedItem $savedItem)
    {
        abort_unless($savedItem->user_id === Auth::id(), 403);

        $data = $request->validate(['notes' => 'nullable|string|max:1000']);
        $savedItem->update($data);

        return back()->with('success', 'Catatan bookmark diperbarui.');
    }

    public function destroy(SavedItem $savedItem)
    {
        abort_unless($savedItem->user_id === Auth::id(), 403);
        $savedItem->delete();

        return back()->with('success', 'Item dihapus dari Saved Items.');
    }
}