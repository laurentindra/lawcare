<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\CaseNote;
use App\Models\ClientNotification;
use App\Models\LegalCase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CaseController extends Controller
{
    public function index(Request $request)
    {
        $query = LegalCase::where('user_id', Auth::id())->withCount(['notes', 'documents']);

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(fn ($w) => $w->where('title', 'like', "%{$q}%")->orWhere('case_number', 'like', "%{$q}%")->orWhere('category', 'like', "%{$q}%"));
        }

        $cases = $query->latest()->get();

        $aiConversations = class_exists(\App\Models\AiConversation::class)
            ? \App\Models\AiConversation::where('user_id', Auth::id())->latest()->take(10)->get()
            : collect();

        return view('client.cases.index', compact('cases', 'aiConversations'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'              => 'required|string|max:200',
            'category'           => 'required|string|max:100',
            'priority'           => 'required|in:low,medium,high',
            'jurisdiction'       => 'nullable|string|max:150',
            'description'        => 'nullable|string',
            'next_action'        => 'nullable|string|max:255',
            'next_deadline'      => 'nullable|date',
            'ai_conversation_id' => 'nullable|integer',
        ]);

        $case = LegalCase::create([
            ...$data,
            'user_id'      => Auth::id(),
            'case_number'  => 'LC-' . date('Y') . '-' . strtoupper(substr(uniqid(), -5)),
            'status'       => 'open',
            'jurisdiction' => $data['jurisdiction'] ?: 'Republik Indonesia',
            'progress'     => 15,
        ]);

        CaseNote::create([
            'legal_case_id' => $case->id,
            'user_id'       => Auth::id(),
            'title'         => 'Case Created',
            'body'          => 'Case opened in Client Portal.',
            'type'          => 'milestone',
        ]);

        ClientNotification::create([
            'user_id'    => Auth::id(),
            'title'      => 'New Case Opened',
            'message'    => "Case {$case->case_number} ({$case->title}) has been created.",
            'category'   => 'case',
            'action_url' => route('client.cases.show', $case),
        ]);

        return redirect()->route('client.cases.show', $case)->with('success', 'Kasus baru berhasil dibuat.');
    }

    public function show(LegalCase $legalCase)
    {
        abort_unless($legalCase->user_id === Auth::id(), 403);
        $legalCase->load(['notes', 'documents', 'appointments']);

        return view('client.cases.show', compact('legalCase'));
    }

    public function update(Request $request, LegalCase $legalCase)
    {
        abort_unless($legalCase->user_id === Auth::id(), 403);

        $data = $request->validate([
            'title'         => 'required|string|max:200',
            'category'      => 'required|string|max:100',
            'status'        => 'required|in:draft,open,in_progress,resolved,closed',
            'priority'      => 'required|in:low,medium,high',
            'jurisdiction'  => 'nullable|string|max:150',
            'description'   => 'nullable|string',
            'next_action'   => 'nullable|string|max:255',
            'next_deadline' => 'nullable|date',
            'progress'      => 'required|integer|min:0|max:100',
        ]);

        $legalCase->update($data);

        return back()->with('success', 'Detail kasus berhasil diperbarui.');
    }

    public function destroy(LegalCase $legalCase)
    {
        abort_unless($legalCase->user_id === Auth::id(), 403);
        $legalCase->delete();

        return redirect()->route('client.cases')->with('success', 'Kasus berhasil dihapus.');
    }

    public function storeNote(Request $request, LegalCase $legalCase)
    {
        abort_unless($legalCase->user_id === Auth::id(), 403);

        $data = $request->validate([
            'title' => 'required|string|max:180',
            'body'  => 'nullable|string',
            'type'  => 'required|in:update,milestone,note',
        ]);

        $legalCase->notes()->create([
            ...$data,
            'user_id' => Auth::id(),
        ]);

        return back()->with('success', 'Catatan timeline berhasil ditambahkan.');
    }
}