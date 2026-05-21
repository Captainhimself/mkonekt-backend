<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Api\V1\Concerns\FormatsApiResponses;
use App\Models\Campaign;
use Illuminate\Http\Request;

class CampaignController extends Controller
{
    use FormatsApiResponses;

    public function index(Request $request)
    {
        $campaigns = Campaign::query()
            ->where('status', 'active')
            ->orderBy('sort_order')
            ->get()
            ->map(fn ($campaign) => $this->campaignPayload($campaign))
            ->values();

        return $this->ok([
            'campaigns' => $campaigns,
            'data' => $campaigns,
        ]);
    }

    public function show(Campaign $campaign)
    {
        return $this->ok([
            'campaign' => $this->campaignPayload($campaign),
            'data' => $this->campaignPayload($campaign),
        ]);
    }

    private function campaignPayload(Campaign $campaign): array
    {
        return [
            'id' => (string) $campaign->id,
            'slug' => $campaign->slug,
            'name' => $campaign->name,
            'title' => $campaign->name,
            'summary' => $campaign->summary,
            'body' => $campaign->body,
            'stage' => $campaign->stage,
            'official_activity' => $campaign->official_activity,
            'cross_activity' => $campaign->cross_activity,
            'image_url' => $campaign->image_url,
            'status' => $campaign->status,
            'created_at' => optional($campaign->created_at)->toIso8601String(),
        ];
    }
}
