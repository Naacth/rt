<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ContactMessage;
use App\Models\Dataset;
use App\Models\Gallery;
use App\Models\Program;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminCmsApiController extends Controller
{
    public function programsIndex(): JsonResponse
    {
        return response()->json(['data' => Program::with('partner')->orderByDesc('id')->get()]);
    }

    public function programsStore(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title_id' => ['required', 'string', 'max:200'],
            'title_en' => ['nullable', 'string', 'max:200'],
            'summary_id' => ['nullable', 'string'],
            'summary_en' => ['nullable', 'string'],
            'content_id' => ['nullable', 'string'],
            'content_en' => ['nullable', 'string'],
            'status' => ['required', 'in:planned,active,completed'],
            'is_featured' => ['nullable', 'boolean'],
            'started_at' => ['nullable', 'date'],
            'partner_id' => ['nullable', 'exists:partners,id'],
        ]);

        $validated['slug'] = Str::slug($validated['title_id']).'-'.Str::lower(Str::random(4));
        $program = Program::create($validated);
        ActivityLog::record('program.created', $program, ['title' => $program->title_id]);

        return response()->json(['data' => $program], 201);
    }

    public function programsUpdate(Request $request, Program $program): JsonResponse
    {
        $validated = $request->validate([
            'title_id' => ['sometimes', 'string', 'max:200'],
            'title_en' => ['nullable', 'string', 'max:200'],
            'summary_id' => ['nullable', 'string'],
            'summary_en' => ['nullable', 'string'],
            'content_id' => ['nullable', 'string'],
            'content_en' => ['nullable', 'string'],
            'status' => ['sometimes', 'in:planned,active,completed'],
            'is_featured' => ['nullable', 'boolean'],
            'started_at' => ['nullable', 'date'],
            'partner_id' => ['nullable', 'exists:partners,id'],
        ]);

        $program->update($validated);
        ActivityLog::record('program.updated', $program, ['title' => $program->title_id]);

        return response()->json(['data' => $program]);
    }

    public function programsDestroy(Program $program): JsonResponse
    {
        ActivityLog::record('program.deleted', $program, ['title' => $program->title_id]);
        $program->delete();

        return response()->json(['message' => 'Program dihapus.']);
    }

    public function galleryIndex(): JsonResponse
    {
        return response()->json(['data' => Gallery::with('photos')->orderBy('order')->orderByDesc('id')->get()]);
    }

    public function galleryStore(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'album' => ['required', 'string', 'max:100'],
            'caption_id' => ['nullable', 'string'],
            'caption_en' => ['nullable', 'string'],
            'taken_at' => ['nullable', 'date'],
            'order' => ['nullable', 'integer'],
            'is_featured' => ['nullable', 'boolean'],
            'image' => ['required_without:images', 'image', 'max:5120'],
            'images' => ['required_without:image', 'array', 'min:1'],
            'images.*' => ['image', 'max:5120'],
        ]);

        $files = $request->hasFile('images') ? $request->file('images') : [$request->file('image')];
        $storedPaths = [];
        foreach ($files as $file) {
            $storedPaths[] = 'storage/'.$file->store('gallery', 'public');
        }

        $item = Gallery::create([
            'title' => $validated['title'],
            'album' => $validated['album'],
            'image_path' => $storedPaths[0],
            'caption_id' => $validated['caption_id'] ?? null,
            'caption_en' => $validated['caption_en'] ?? null,
            'taken_at' => $validated['taken_at'] ?? null,
            'order' => $validated['order'] ?? 0,
            'is_featured' => (bool) ($validated['is_featured'] ?? false),
        ]);

        foreach ($storedPaths as $index => $path) {
            $item->photos()->create([
                'image_path' => $path,
                'order' => $index,
            ]);
        }

        $item->load('photos');

        ActivityLog::record('gallery.created', $item, ['title' => $item->title]);

        return response()->json(['data' => $item], 201);
    }

    public function galleryUpdate(Request $request, Gallery $gallery): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['sometimes', 'string', 'max:200'],
            'album' => ['sometimes', 'string', 'max:100'],
            'caption_id' => ['nullable', 'string'],
            'caption_en' => ['nullable', 'string'],
            'taken_at' => ['nullable', 'date'],
            'order' => ['nullable', 'integer'],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        $gallery->update($validated);

        return response()->json(['data' => $gallery]);
    }

    public function galleryDestroy(Gallery $gallery): JsonResponse
    {
        $gallery->delete();

        return response()->json(['message' => 'Foto galeri dihapus.']);
    }

    public function testimonialsIndex(): JsonResponse
    {
        return response()->json(['data' => Testimonial::orderByDesc('id')->get()]);
    }

    public function testimonialsStore(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'role' => ['nullable', 'string', 'max:120'],
            'content_id' => ['required', 'string'],
            'content_en' => ['nullable', 'string'],
            'rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $item = Testimonial::create($validated);

        return response()->json(['data' => $item], 201);
    }

    public function testimonialsUpdate(Request $request, Testimonial $testimonial): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:120'],
            'role' => ['nullable', 'string', 'max:120'],
            'content_id' => ['sometimes', 'string'],
            'content_en' => ['nullable', 'string'],
            'rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $testimonial->update($validated);

        return response()->json(['data' => $testimonial]);
    }

    public function testimonialsDestroy(Testimonial $testimonial): JsonResponse
    {
        $testimonial->delete();

        return response()->json(['message' => 'Testimoni dihapus.']);
    }

    public function datasetsIndex(): JsonResponse
    {
        return response()->json(['data' => Dataset::withCount('entries')->get()]);
    }

    public function datasetsStore(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name_id' => ['required', 'string', 'max:180'],
            'name_en' => ['nullable', 'string', 'max:180'],
            'unit' => ['required', 'string', 'max:50'],
            'description' => ['nullable', 'string'],
            'description_en' => ['nullable', 'string'],
        ]);

        $validated['slug'] = Str::slug($validated['name_id']).'-'.Str::lower(Str::random(4));
        $dataset = Dataset::create($validated);

        return response()->json(['data' => $dataset], 201);
    }

    public function datasetsUpdate(Request $request, Dataset $dataset): JsonResponse
    {
        $validated = $request->validate([
            'name_id' => ['sometimes', 'string', 'max:180'],
            'name_en' => ['nullable', 'string', 'max:180'],
            'unit' => ['sometimes', 'string', 'max:50'],
            'description' => ['nullable', 'string'],
            'description_en' => ['nullable', 'string'],
        ]);

        $dataset->update($validated);

        return response()->json(['data' => $dataset]);
    }

    public function datasetsDestroy(Dataset $dataset): JsonResponse
    {
        $dataset->delete();

        return response()->json(['message' => 'Dataset dihapus.']);
    }

    public function settingsIndex(): JsonResponse
    {
        return response()->json(['data' => SiteSetting::all()]);
    }

    public function settingsUpdate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'settings' => ['required', 'array'],
        ]);

        foreach ($validated['settings'] as $key => $val) {
            SiteSetting::setValue((string) $key, $val);
        }

        ActivityLog::record('settings.updated', null, ['keys' => array_keys($validated['settings'])]);

        return response()->json(['message' => 'Pengaturan diperbarui.', 'data' => SiteSetting::getAllCached()]);
    }

    public function messagesIndex(Request $request): JsonResponse
    {
        $messages = ContactMessage::query()
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->orderByDesc('created_at')
            ->paginate(25);

        return response()->json($messages);
    }

    public function messagesUpdate(Request $request, ContactMessage $message): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:new,read,replied'],
        ]);
        $message->update($validated);

        return response()->json(['data' => $message]);
    }

    public function messagesDestroy(ContactMessage $message): JsonResponse
    {
        $message->delete();

        return response()->json(['message' => 'Pesan dihapus.']);
    }
}

