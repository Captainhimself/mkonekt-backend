<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Api\V1\Concerns\FormatsApiResponses;
use App\Models\EventItem;
use App\Models\GalleryItem;
use App\Models\NewsItem;
use App\Models\Testimonial;
use App\Models\WeatherReport;
use Illuminate\Http\Request;

class ContentController extends Controller
{
    use FormatsApiResponses;

    public function news(Request $request)
    {
        $query = NewsItem::query()->where('status', 'published')->latest('published_at');

        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        $items = $query->paginate((int) $request->input('per_page', 20));
        $data = collect($items->items())->map(fn ($item) => $this->newsPayload($item))->values();

        return $this->ok(['news' => $data, 'data' => $data]);
    }

    public function showNews(NewsItem $newsItem)
    {
        return $this->ok(['news' => $this->newsPayload($newsItem), 'data' => $this->newsPayload($newsItem)]);
    }

    public function events(Request $request)
    {
        $items = EventItem::query()
            ->where('status', 'published')
            ->orderBy('start_at')
            ->get()
            ->map(fn ($event) => [
                'id' => (string) $event->id,
                'title' => $event->title,
                'description' => $event->description,
                'location' => $event->location,
                'start_at' => optional($event->start_at)->toIso8601String(),
                'end_at' => optional($event->end_at)->toIso8601String(),
                'image_url' => $event->image_url,
                'date' => optional($event->start_at)->format('M d, Y'),
            ])
            ->values();

        return $this->ok(['events' => $items, 'data' => $items]);
    }

    public function showEvent(EventItem $eventItem)
    {
        return $this->ok(['event' => $eventItem, 'data' => $eventItem]);
    }

    public function weather(Request $request)
    {
        $query = WeatherReport::query()->latest('forecast_date');

        if ($request->filled('region')) {
            $query->where('region', 'like', '%'.$request->string('region')->toString().'%');
        }

        $items = $query->limit(20)->get()->map(fn ($report) => [
            'id' => (string) $report->id,
            'region' => $report->region,
            'condition' => $report->condition,
            'temperature_c' => (float) $report->temperature_c,
            'humidity' => (int) $report->humidity,
            'wind_speed_kph' => (float) $report->wind_speed_kph,
            'rainfall_probability' => (int) $report->rainfall_probability,
            'advisory' => $report->advisory,
            'forecast_date' => optional($report->forecast_date)->toDateString(),
        ])->values();

        return $this->ok(['weather' => $items, 'data' => $items]);
    }

    public function testimonials()
    {
        $items = Testimonial::query()
            ->where('status', 'published')
            ->latest()
            ->get()
            ->map(fn ($item) => [
                'id' => (string) $item->id,
                'name' => $item->name,
                'role' => $item->role,
                'location' => $item->location,
                'message' => $item->message,
                'video_url' => $item->video_url,
                'avatar_url' => $item->avatar_url,
            ])->values();

        return $this->ok(['testimonials' => $items, 'data' => $items]);
    }

    public function gallery()
    {
        $items = GalleryItem::query()
            ->where('status', 'published')
            ->latest('event_date')
            ->get()
            ->map(fn ($item) => [
                'id' => (string) $item->id,
                'title' => $item->title,
                'caption' => $item->caption,
                'type' => $item->type,
                'url' => $item->url,
                'thumbnail_url' => $item->thumbnail_url,
                'event_date' => optional($item->event_date)->toDateString(),
            ])->values();

        return $this->ok(['gallery' => $items, 'data' => $items]);
    }

    private function newsPayload(NewsItem $item): array
    {
        return [
            'id' => (string) $item->id,
            'slug' => $item->slug,
            'title' => $item->title,
            'summary' => $item->summary,
            'body' => $item->body,
            'category' => $item->category,
            'imageUrl' => $item->image_url,
            'image_url' => $item->image_url,
            'youtube_url' => $item->youtube_url,
            'date' => optional($item->published_at)->format('M d, Y'),
            'published_at' => optional($item->published_at)->toIso8601String(),
        ];
    }
}
