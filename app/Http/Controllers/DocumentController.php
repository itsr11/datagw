<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Services\DocumentEncryptionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DocumentController extends Controller
{
    public function __construct(private readonly DocumentEncryptionService $encryptionService)
    {
    }

    public function index(Request $request): View
    {
        $documents = $request->user()
            ->documents()
            ->latest()
            ->get();

        return view('documents.index', compact('documents'));
    }

    public function store(Request $request): RedirectResponse
    {
        $maxKb = (int) config('datagw.max_file_size_kb', 5120);

        $validated = $request->validate([
            'label' => ['required', 'string', 'max:120'],
            'file' => ['required', 'file', "max:{$maxKb}"],
            'is_ephemeral' => ['nullable', 'boolean'],
        ]);

        $this->encryptionService->storeUploadedFile(
            $request->user(),
            $request->file('file'),
            $validated['label'],
            $request->boolean('is_ephemeral', true)
        );

        return redirect()
            ->route('documents.index')
            ->with('success', 'Dokumen berhasil dienkripsi (AES-256-GCM) dan disimpan di Vault privat.');
    }

    public function destroy(Request $request, Document $document): RedirectResponse
    {
        abort_unless($document->user_id === $request->user()->id, 403);

        $this->encryptionService->purgeDocument($document);

        return redirect()
            ->route('documents.index')
            ->with('success', 'Dokumen berhasil dihapus permanen dari storage. Riwayat log audit tetap terjaga.');
    }
}
