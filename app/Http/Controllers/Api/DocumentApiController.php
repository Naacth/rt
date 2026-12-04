<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\DocumentCategory;
use App\Services\DocumentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentApiController extends Controller
{
    public function __construct(protected DocumentService $documentService) {}

    public function index(Request $request): JsonResponse
    {
        $docs = Document::query()
            ->with('category:id,name,name_en,slug')
            ->where('is_active', true)
            ->when($request->filled('category_id'), fn ($q) => $q->where('category_id', $request->integer('category_id')))
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = '%'.$request->string('search').'%';
                $q->where(fn ($sub) => $sub->where('title', 'like', $term)->orWhere('description', 'like', $term));
            })
            ->orderBy('order')
            ->orderByDesc('published_at')
            ->get();

        return response()->json(['data' => $docs]);
    }

    public function download(int $id): StreamedResponse
    {
        $document = Document::where('is_active', true)->findOrFail($id);

        return $this->documentService->download($document);
    }

    public function adminIndex(): JsonResponse
    {
        return response()->json([
            'data' => Document::with('category')->orderBy('order')->orderByDesc('id')->get(),
        ]);
    }

    public function adminStore(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:document_categories,id'],
            'title' => ['required', 'string', 'max:200'],
            'title_en' => ['nullable', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:2000'],
            'description_en' => ['nullable', 'string', 'max:2000'],
            'requirements' => ['nullable', 'string', 'max:3000'],
            'requirements_en' => ['nullable', 'string', 'max:3000'],
            'version' => ['nullable', 'string', 'max:20'],
            'order' => ['nullable', 'integer'],
            'is_active' => ['nullable', 'boolean'],
            'file' => ['required', 'file', 'mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png', 'max:5120'],
        ]);

        $document = $this->documentService->createDocument($validated, $request->file('file'), $request->user());

        return response()->json(['data' => $document->load('category')], 201);
    }

    public function adminUpdate(Request $request, Document $document): JsonResponse
    {
        $validated = $request->validate([
            'category_id' => ['sometimes', 'exists:document_categories,id'],
            'title' => ['sometimes', 'string', 'max:200'],
            'title_en' => ['nullable', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:2000'],
            'description_en' => ['nullable', 'string', 'max:2000'],
            'requirements' => ['nullable', 'string', 'max:3000'],
            'requirements_en' => ['nullable', 'string', 'max:3000'],
            'version' => ['nullable', 'string', 'max:20'],
            'order' => ['nullable', 'integer'],
            'is_active' => ['nullable', 'boolean'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png', 'max:5120'],
        ]);

        $updated = $this->documentService->updateDocument($document, $validated, $request->file('file'), $request->user());

        return response()->json(['data' => $updated->load('category')]);
    }

    public function adminDestroy(Document $document): JsonResponse
    {
        $document->delete();

        return response()->json(['message' => 'Dokumen dihapus.']);
    }

    public function categories(): JsonResponse
    {
        return response()->json(['data' => DocumentCategory::orderBy('order')->get()]);
    }

    public function storeCategory(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'name_en' => ['nullable', 'string', 'max:100'],
            'order' => ['nullable', 'integer'],
        ]);

        $cat = DocumentCategory::create([
            'name' => $validated['name'],
            'name_en' => $validated['name_en'] ?? null,
            'slug' => Str::slug($validated['name']),
            'order' => $validated['order'] ?? 0,
        ]);

        return response()->json(['data' => $cat], 201);
    }

    public function updateCategory(Request $request, DocumentCategory $documentCategory): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'name_en' => ['nullable', 'string', 'max:100'],
            'order' => ['nullable', 'integer'],
        ]);

        $documentCategory->update($validated);

        return response()->json(['data' => $documentCategory]);
    }

    public function destroyCategory(DocumentCategory $documentCategory): JsonResponse
    {
        if ($documentCategory->documents()->exists()) {
            return response()->json(['message' => 'Kategori masih memiliki dokumen.'], 422);
        }

        $documentCategory->delete();

        return response()->json(['message' => 'Kategori dokumen dihapus.']);
    }
}

