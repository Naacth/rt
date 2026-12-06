<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ContactMessage;
use App\Models\Dataset;
use App\Models\DatasetEntry;
use App\Models\Gallery;
use App\Models\GalleryPhoto;
use App\Models\Partner;
use App\Models\Program;
use App\Models\Survey;
use App\Models\Testimonial;
use App\Services\ExportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class CmsController extends Controller
{
    public function __construct(protected ExportService $exportService) {}

    public function programs(): View
    {
        $programs = Program::with('partner')->orderByDesc('id')->get();
        $partners = Partner::orderBy('name')->get();

        return view('admin.cms.programs', compact('programs', 'partners'));
    }

    public function storeProgram(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title_id' => ['required', 'string', 'max:200'],
            'title_en' => ['nullable', 'string', 'max:200'],
            'summary_id' => ['nullable', 'string'],
            'summary_en' => ['nullable', 'string'],
            'content_id' => ['nullable', 'string'],
            'content_en' => ['nullable', 'string'],
            'status' => ['required', 'in:planned,active,completed'],
            'started_at' => ['nullable', 'date'],
            'partner_id' => ['nullable', 'exists:partners,id'],
            'is_featured' => ['nullable', 'boolean'],
        ]);
        $validated['slug'] = Str::slug($validated['title_id']).'-'.Str::lower(Str::random(4));
        $validated['is_featured'] = $request->boolean('is_featured');

        $program = Program::create($validated);
        ActivityLog::record('program.created', $program, ['title' => $program->title_id]);

        return back()->with('success', 'Program berhasil ditambahkan.');
    }

    public function updateProgram(Request $request, Program $program): RedirectResponse
    {
        $validated = $request->validate([
            'title_id' => ['required', 'string', 'max:200'],
            'title_en' => ['nullable', 'string', 'max:200'],
            'summary_id' => ['nullable', 'string'],
            'summary_en' => ['nullable', 'string'],
            'content_id' => ['nullable', 'string'],
            'content_en' => ['nullable', 'string'],
            'status' => ['required', 'in:planned,active,completed'],
            'started_at' => ['nullable', 'date'],
            'partner_id' => ['nullable', 'exists:partners,id'],
            'is_featured' => ['nullable', 'boolean'],
        ]);
        $validated['is_featured'] = $request->boolean('is_featured');
        $program->update($validated);
        ActivityLog::record('program.updated', $program, ['title' => $program->title_id]);

        return back()->with('success', 'Program diperbarui.');
    }

    public function destroyProgram(Program $program): RedirectResponse
    {
        $program->delete();

        return back()->with('success', 'Program dihapus.');
    }

    public function storePartner(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'website' => ['nullable', 'url', 'max:255'],
            'description' => ['nullable', 'string'],
            'description_en' => ['nullable', 'string'],
        ]);
        Partner::create($validated);

        return back()->with('success', 'Mitra CSR ditambahkan.');
    }

    public function gallery(): View
    {
        $items = Gallery::with('photos')->orderBy('order')->orderByDesc('id')->get();

        return view('admin.cms.gallery', compact('items'));
    }

    public function storeGallery(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'album' => ['required', 'string', 'max:100'],
            'caption_id' => ['nullable', 'string'],
            'caption_en' => ['nullable', 'string'],
            'taken_at' => ['nullable', 'date'],
            'is_featured' => ['nullable', 'boolean'],
            'images' => ['required', 'array', 'min:1'],
            'images.*' => ['image', 'max:5120'],
        ]);

        $storedPaths = [];
        foreach ($request->file('images') as $file) {
            $storedPaths[] = 'storage/'.$file->store('gallery', 'public');
        }

        $gallery = Gallery::create([
            'title' => $validated['title'],
            'album' => $validated['album'],
            'image_path' => $storedPaths[0],
            'caption_id' => $validated['caption_id'] ?? null,
            'caption_en' => $validated['caption_en'] ?? null,
            'taken_at' => $validated['taken_at'] ?? now()->toDateString(),
            'is_featured' => $request->boolean('is_featured'),
        ]);

        foreach ($storedPaths as $index => $path) {
            $gallery->photos()->create([
                'image_path' => $path,
                'order' => $index,
            ]);
        }

        ActivityLog::record('gallery.created', $gallery, [
            'title' => $gallery->title,
            'photos_count' => count($storedPaths),
        ]);

        return back()->with('success', 'Kegiatan galeri dengan '.count($storedPaths).' foto berhasil diunggah.');
    }

    public function addGalleryPhotos(Request $request, Gallery $gallery): RedirectResponse
    {
        $request->validate([
            'images' => ['required', 'array', 'min:1'],
            'images.*' => ['image', 'max:5120'],
        ]);

        // Ensure legacy single-photo activities keep their cover in gallery_photos
        if ($gallery->photos()->count() === 0 && $gallery->image_path) {
            $gallery->photos()->create([
                'image_path' => $gallery->image_path,
                'order' => 0,
            ]);
        }

        $nextOrder = ($gallery->photos()->max('order') ?? -1) + 1;
        $added = 0;

        foreach ($request->file('images') as $file) {
            $path = 'storage/'.$file->store('gallery', 'public');
            $gallery->photos()->create([
                'image_path' => $path,
                'order' => $nextOrder++,
            ]);
            if (! $gallery->image_path) {
                $gallery->update(['image_path' => $path]);
            }
            $added++;
        }

        return back()->with('success', $added.' foto tambahan berhasil diunggah ke kegiatan "'.$gallery->title.'".');
    }

    public function destroyGalleryPhoto(Gallery $gallery, GalleryPhoto $photo): RedirectResponse
    {
        abort_if($photo->gallery_id !== $gallery->id, 404);

        if ($gallery->photos()->count() <= 1) {
            return back()->with('error', 'Kegiatan minimal harus memiliki 1 foto. Gunakan tombol Hapus Kegiatan jika ingin menghapus seluruh kegiatan.');
        }

        $deletedPath = $photo->image_path;
        $photo->delete();

        if (str_starts_with($deletedPath, 'storage/')) {
            Storage::disk('public')->delete(substr($deletedPath, 8));
        }

        if ($gallery->image_path === $deletedPath) {
            $nextCover = $gallery->photos()->first();
            $gallery->update(['image_path' => $nextCover?->image_path ?? '']);
        }

        return back()->with('success', 'Foto berhasil dihapus dari kegiatan.');
    }

    public function destroyGallery(Gallery $gallery): RedirectResponse
    {
        $paths = $gallery->photos()->pluck('image_path')->push($gallery->image_path)->filter()->unique();
        foreach ($paths as $path) {
            if (str_starts_with($path, 'storage/')) {
                Storage::disk('public')->delete(substr($path, 8));
            }
        }

        $gallery->delete();

        return back()->with('success', 'Kegiatan galeri beserta seluruh fotonya dihapus.');
    }

    public function testimonials(): View
    {
        $testimonials = Testimonial::orderByDesc('id')->get();

        return view('admin.cms.testimonials', compact('testimonials'));
    }

    public function storeTestimonial(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'role' => ['nullable', 'string', 'max:120'],
            'content_id' => ['required', 'string'],
            'content_en' => ['nullable', 'string'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'is_published' => ['nullable', 'boolean'],
        ]);
        $validated['is_published'] = $request->boolean('is_published');
        Testimonial::create($validated);

        return back()->with('success', 'Testimoni ditambahkan.');
    }

    public function toggleTestimonial(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->update(['is_published' => ! $testimonial->is_published]);

        return back()->with('success', 'Status publikasi testimoni diubah.');
    }

    public function destroyTestimonial(Testimonial $testimonial): RedirectResponse
    {
        $testimonial->delete();

        return back()->with('success', 'Testimoni dihapus.');
    }

    public function datasets(): View
    {
        $datasets = Dataset::with(['entries' => fn ($q) => $q->orderByDesc('measured_at')])->get();

        return view('admin.cms.datasets', compact('datasets'));
    }

    public function storeDataset(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name_id' => ['required', 'string', 'max:180'],
            'name_en' => ['nullable', 'string', 'max:180'],
            'unit' => ['required', 'string', 'max:50'],
            'description' => ['nullable', 'string'],
        ]);
        $validated['slug'] = Str::slug($validated['name_id']).'-'.Str::lower(Str::random(4));
        Dataset::create($validated);

        return back()->with('success', 'Dataset dibuat.');
    }

    public function storeDatasetEntry(Request $request, Dataset $dataset): RedirectResponse
    {
        $validated = $request->validate([
            'measured_at' => ['required', 'date'],
            'value' => ['required', 'numeric'],
            'location' => ['nullable', 'string', 'max:150'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);
        $dataset->entries()->create($validated);

        return back()->with('success', 'Entri pengukuran ditambahkan.');
    }

    public function importDatasetCsv(Request $request, Dataset $dataset): RedirectResponse
    {
        $request->validate(['csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:2048']]);
        $handle = fopen($request->file('csv_file')->getRealPath(), 'r');
        $header = fgetcsv($handle);
        $count = 0;

        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) >= 2 && strtotime($row[0]) !== false && is_numeric($row[1])) {
                $dataset->entries()->create([
                    'measured_at' => date('Y-m-d', strtotime($row[0])),
                    'value' => (float) $row[1],
                    'location' => $row[2] ?? null,
                    'note' => $row[3] ?? null,
                ]);
                $count++;
            }
        }
        fclose($handle);

        return back()->with('success', "{$count} baris data berhasil diimpor.");
    }

    public function destroyDatasetEntry(DatasetEntry $entry): RedirectResponse
    {
        $entry->delete();

        return back()->with('success', 'Entri pengukuran dihapus.');
    }

    public function messages(Request $request): View
    {
        $status = $request->query('status');
        $messages = ContactMessage::query()
            ->when($status, fn ($q) => $q->where('status', $status))
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('admin.cms.messages', compact('messages', 'status'));
    }

    public function updateMessageStatus(Request $request, ContactMessage $message): RedirectResponse
    {
        $validated = $request->validate(['status' => ['required', 'in:new,read,replied']]);
        $message->update($validated);

        return back()->with('success', 'Status pesan diperbarui.');
    }

    public function destroyMessage(ContactMessage $message): RedirectResponse
    {
        $message->delete();

        return back()->with('success', 'Pesan dihapus.');
    }

    public function exportMessages(): Response
    {
        $rows = ContactMessage::orderByDesc('created_at')->get()->map(fn ($m) => [
            $m->created_at?->toDateTimeString(),
            $m->name,
            $m->email,
            $m->phone ?? '-',
            $m->status,
            $m->message,
        ])->all();

        return $this->exportService->downloadCsv('pesan-masuk-rt05.csv', ['Tanggal', 'Nama', 'Email', 'Telepon', 'Status', 'Pesan'], $rows);
    }

    public function surveys(): View
    {
        $surveys = Survey::withCount(['questions', 'responses'])->with('questions.answers')->orderByDesc('id')->get();

        return view('admin.cms.surveys', compact('surveys'));
    }

    public function storeSurvey(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'title_en' => ['nullable', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);
        $validated['is_active'] = $request->boolean('is_active');
        $validated['starts_at'] = now();
        Survey::create($validated);

        return back()->with('success', 'Survei baru dibuat.');
    }

    public function storeSurveyQuestion(Request $request, Survey $survey): RedirectResponse
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'max:255'],
            'question_en' => ['nullable', 'string', 'max:255'],
            'type' => ['required', 'in:text,choice,rating'],
            'options_text' => ['nullable', 'string'],
        ]);

        $options = null;
        if ($validated['type'] === 'choice' && ! empty($validated['options_text'])) {
            $options = array_values(array_filter(array_map('trim', explode(',', $validated['options_text']))));
        } elseif ($validated['type'] === 'rating') {
            $options = ['1', '2', '3', '4', '5'];
        }

        $survey->questions()->create([
            'question' => $validated['question'],
            'question_en' => $validated['question_en'] ?? null,
            'type' => $validated['type'],
            'options' => $options,
            'order' => $survey->questions()->count() + 1,
        ]);

        return back()->with('success', 'Pertanyaan survei ditambahkan.');
    }

    public function toggleSurvey(Survey $survey): RedirectResponse
    {
        $survey->update(['is_active' => ! $survey->is_active]);

        return back()->with('success', 'Status survei diperbarui.');
    }

    public function exportSurvey(Survey $survey): Response
    {
        $survey->load(['questions', 'responses.answers']);
        $headers = array_merge(['Submitted At'], $survey->questions->pluck('question')->all());
        $rows = $survey->responses->map(function ($resp) use ($survey) {
            $byQ = $resp->answers->pluck('answer', 'question_id');
            $row = [$resp->submitted_at?->toDateTimeString()];
            foreach ($survey->questions as $q) {
                $row[] = $byQ[$q->id] ?? '-';
            }

            return $row;
        })->all();

        return $this->exportService->downloadCsv("hasil-survei-{$survey->id}.csv", $headers, $rows);
    }
}

