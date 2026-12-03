<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\ClientDocument;
use App\Models\LegalCase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function index(Request $request)
    {
        $query = ClientDocument::where('user_id', Auth::id())->with('legalCase');

        if ($request->filled('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }
        if ($request->filled('legal_case_id')) {
            $query->where('legal_case_id', $request->legal_case_id);
        }

        $documents = $query->latest()->get();
        $cases = LegalCase::where('user_id', Auth::id())->orderBy('title')->get();

        return view('client.documents.index', compact('documents', 'cases'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'         => 'required|string|max:200',
            'category'      => 'required|in:contract,evidence,identity,court_filing,correspondence,other',
            'legal_case_id' => 'nullable|exists:legal_cases,id',
            'file'          => 'required|file|max:10240|mimes:pdf,doc,docx,jpg,jpeg,png,txt',
            'notes'         => 'nullable|string',
        ]);

        $file = $request->file('file');
        $path = $file->store('client-documents/' . Auth::id(), 'public');

        ClientDocument::create([
            'user_id'       => Auth::id(),
            'legal_case_id' => $data['legal_case_id'] ?? null,
            'title'         => $data['title'],
            'category'      => $data['category'],
            'file_path'     => $path,
            'file_name'     => $file->getClientOriginalName(),
            'file_size'     => $file->getSize(),
            'mime_type'     => $file->getMimeType(),
            'notes'         => $data['notes'] ?? null,
        ]);

        return back()->with('success', 'Dokumen berhasil diunggah ke Vault.');
    }

    public function download(ClientDocument $document)
    {
        abort_unless($document->user_id === Auth::id(), 403);
        abort_unless(Storage::disk('public')->exists($document->file_path), 404);

        return Storage::disk('public')->download($document->file_path, $document->file_name);
    }

    public function destroy(ClientDocument $document)
    {
        abort_unless($document->user_id === Auth::id(), 403);

        if (Storage::disk('public')->exists($document->file_path)) {
            Storage::disk('public')->delete($document->file_path);
        }
        $document->delete();

        return back()->with('success', 'Dokumen berhasil dihapus.');
    }
}