<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Api\V1\Concerns\FormatsApiResponses;
use App\Models\Campaign;
use App\Models\MchongoEntry;
use Illuminate\Http\Request;

class MchongoController extends Controller
{
    use FormatsApiResponses;

    public function enter(Request $request)
    {
        $validated = $request->validate([
            'campaign_id' => ['nullable', 'integer', 'exists:campaigns,id'],
            'answers' => ['nullable', 'array'],
            'score' => ['nullable', 'integer', 'min:0', 'max:100'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        $campaignId = $validated['campaign_id']
            ?? Campaign::where('slug', 'mchongo-pembejeo')->value('id');

        $entry = MchongoEntry::create([
            'user_id' => $request->user()->id,
            'campaign_id' => $campaignId,
            'answers' => $validated['answers'] ?? [],
            'score' => $validated['score'] ?? 0,
            'status' => 'submitted',
            'is_winner' => false,
            'admin_note' => $validated['note'] ?? null,
        ])->load(['campaign', 'user']);

        return $this->ok([
            'message' => 'Umejiunga na kampeni ya elimu ya Mchongo Pembejeo.',
            'entry' => $this->entryPayload($entry),
            'data' => $this->entryPayload($entry),
        ], 201);
    }

    public function myStatus(Request $request)
    {
        $entries = MchongoEntry::query()
            ->with(['campaign'])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get()
            ->map(fn ($entry) => $this->entryPayload($entry))
            ->values();

        return $this->ok([
            'entries' => $entries,
            'data' => $entries,
            'has_entered' => $entries->isNotEmpty(),
        ]);
    }

    public function winners()
    {
        $winners = MchongoEntry::query()
            ->with(['campaign', 'user'])
            ->where('is_winner', true)
            ->latest()
            ->limit(30)
            ->get()
            ->map(fn ($entry) => $this->entryPayload($entry))
            ->values();

        return $this->ok([
            'winners' => $winners,
            'data' => $winners,
        ]);
    }

    private function entryPayload(MchongoEntry $entry): array
    {
        return [
            'id' => (string) $entry->id,
            'campaign_id' => (string) $entry->campaign_id,
            'campaign_name' => $entry->campaign?->name,
            'user_id' => (string) $entry->user_id,
            'name' => $entry->user?->name,
            'phone' => $entry->user?->phone,
            'score' => (int) $entry->score,
            'status' => $entry->status,
            'is_winner' => (bool) $entry->is_winner,
            'created_at' => optional($entry->created_at)->toIso8601String(),
        ];
    }
}
