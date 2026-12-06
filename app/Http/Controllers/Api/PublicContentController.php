<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Dataset;
use App\Models\Gallery;
use App\Models\Program;
use App\Models\Survey;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PublicContentController extends Controller
{
    public function programs(): JsonResponse
    {
        $programs = Program::with('partner:id,name,logo,website')
            ->orderByDesc('is_featured')
            ->orderByDesc('started_at')
            ->get();

        return response()->json(['data' => $programs]);
    }

    public function showProgram(string $slug): JsonResponse
    {
        $program = Program::with('partner:id,name,logo,website,description,description_en')
            ->where('slug', $slug)
            ->firstOrFail();

        return response()->json(['data' => $program]);
    }

    public function gallery(Request $request): JsonResponse
    {
        $items = Gallery::query()
            ->with('photos')
            ->when($request->filled('album'), fn ($q) => $q->where('album', $request->string('album')))
            ->orderBy('order')
            ->orderByDesc('taken_at')
            ->get();

        return response()->json(['data' => $items]);
    }

    public function dataset(string $slug): JsonResponse
    {
        $dataset = Dataset::with(['entries' => fn ($q) => $q->orderBy('measured_at')])
            ->where('slug', $slug)
            ->firstOrFail();

        return response()->json(['data' => $dataset]);
    }

    public function storeContact(Request $request): JsonResponse
    {
        if ($request->filled('_hp_website')) {
            return response()->json(['message' => 'Pesan berhasil dikirim.'], 201);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'message' => ['required', 'string', 'min:5', 'max:2000'],
        ]);

        $msg = ContactMessage::create([
            'name' => strip_tags($validated['name']),
            'email' => $validated['email'],
            'phone' => $validated['phone'] ? strip_tags($validated['phone']) : null,
            'message' => strip_tags($validated['message']),
            'status' => 'new',
            'ip_address' => $request->ip(),
        ]);

        return response()->json([
            'message' => 'Pesan berhasil dikirim.',
            'data' => ['id' => $msg->id],
        ], 201);
    }

    public function storeSurveyResponse(Request $request, int $id): JsonResponse
    {
        $survey = Survey::with('questions')->findOrFail($id);

        if (! $survey->isCurrentlyOpen()) {
            return response()->json(['message' => 'Survei ini sudah tidak aktif.'], 422);
        }

        $fingerprint = $request->input('device_fingerprint') ?: ($request->ip().'|'.$request->userAgent());
        $hash = hash('sha256', $survey->id.'|'.$fingerprint);

        $alreadySubmitted = $survey->responses()
            ->where('respondent_hash', $hash)
            ->where('submitted_at', '>=', now()->subDays(7))
            ->exists();

        if ($alreadySubmitted) {
            return response()->json(['message' => 'Anda sudah mengisi survei ini pada periode ini.'], 429);
        }

        $rules = [];
        foreach ($survey->questions as $question) {
            $rules["answers.{$question->id}"] = $question->is_required
                ? ['required', 'string', 'max:2000']
                : ['nullable', 'string', 'max:2000'];
        }
        $validated = $request->validate($rules);

        $response = DB::transaction(function () use ($survey, $hash, $validated) {
            $resp = $survey->responses()->create([
                'respondent_hash' => $hash,
                'submitted_at' => now(),
            ]);

            foreach ($survey->questions as $question) {
                $val = $validated['answers'][$question->id] ?? null;
                if ($val !== null && $val !== '') {
                    $resp->answers()->create([
                        'question_id' => $question->id,
                        'answer' => strip_tags((string) $val),
                    ]);
                }
            }

            return $resp;
        });

        return response()->json([
            'message' => 'Terima kasih, jawaban survei Anda telah tersimpan.',
            'data' => ['response_id' => $response->id],
        ], 201);
    }
}

