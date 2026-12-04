<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\DocumentCategory;
use App\Services\DocumentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DocumentController extends Controller
{
    public function __construct(protected DocumentService $documentService) {}

    public function index(): View
    {
        $documents = Document::with('category', 'uploader')->orderBy('order')->orderByDesc('id')->get();
        $categories = DocumentCategory::orderBy('order')->get();

        return view('admin.documents.index', compact('documents', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:document_categories,id'],
            'title' => ['required', 'string', 'max:200'],
            'title_en' => ['nullable', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:2000'],
            'requirements' => ['nullable', 'string', 'max:3000'],
            'version' => ['nullable', 'string', 'max:20'],
            'order' => ['nullable', 'integer'],
            'is_active' => ['nullable', 'boolean'],
            'file' => ['required', 'file', 'mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png', 'max:5120'],
        ]);
        $validated['is_active'] = $request->boolean('is_active', true);

        $this->documentService->createDocument($validated, $request->file('file'), $request->user());

        return back()->with('success', 'Dokumen layanan warga berhasil diunggah.');
    }

    public function update(Request $request, Document $document): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:document_categories,id'],
            'title' => ['required', 'string', 'max:200'],
            'title_en' => ['nullable', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:2000'],
            'requirements' => ['nullable', 'string', 'max:3000'],
            'version' => ['nullable', 'string', 'max:20'],
            'order' => ['nullable', 'integer'],
            'is_active' => ['nullable', 'boolean'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png', 'max:5120'],
        ]);
        $validated['is_active'] = $request->boolean('is_active');

        $this->documentService->updateDocument($document, $validated, $request->file('file'), $request->user());

        return back()->with('success', 'Dokumen diperbarui.');
    }

    public function destroy(Document $document): RedirectResponse
    {
        $document->delete();

        return back()->with('success', 'Dokumen dihapus.');
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'name_en' => ['nullable', 'string', 'max:100'],
            'order' => ['nullable', 'integer'],
        ]);

        DocumentCategory::create([
            'name' => $validated['name'],
            'name_en' => $validated['name_en'] ?? null,
            'slug' => Str::slug($validated['name']).'-'.Str::lower(Str::random(3)),
            'order' => $validated['order'] ?? 0,
        ]);

        return back()->with('success', 'Kategori dokumen ditambahkan.');
    }
}

