<?php
namespace App\Http\Controllers;

use App\Models\Site;
use App\Services\PingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SiteController extends Controller
{
    public function index()
    {
        $sites = Site::latest()->get();
        return view('index', compact('sites'));
    }

    public function store(Request $request, PingService $pingService)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'url' => 'required|url',
        ]);

        $result = $pingService->check($request->url);

        Site::create([
            'name' => $validated['name'],
            'url' => $validated['url'],
            'is_online' => $result['online'],
            'last_checked_at' => now(),
        ]);

        return redirect()->route('index')->with('status', 'Site toegevoegd!');
    }

    public function recheckAll(PingService $pingService) {
        $sites = Site::all();

        foreach ($sites as $site) {
            $result = $pingService->check($site->url);
            $newStatus = $result['online'];

            if ($site->is_online !== $newStatus) {
                $this->sendDiscordMessage($site, $newStatus);
            }

            $site->update([
                'is_online' => $newStatus,
                'last_checked_at' => now()
            ]);
        }
        return redirect()->back();
    }

    protected function sendDiscordMessage($site, $isOnline)
    {
        $webhookUrl = env('DISCORD_WEBHOOK_URL');

        if (!$webhookUrl) {
            \Log::error("Discord Webhook URL niet gevonden in .env");
            return;
        }

        Http::post($webhookUrl, [
            'embeds' => [[
                'title' => "Status Update: {$site->name}",
                'description' => $isOnline ? "✅ **WEER ONLINE**" : "🚨 **OFFLINE GEGAAN**",
                'color' => $isOnline ? 3066993 : 15158332,
                'fields' => [
                    ['name' => 'URL', 'value' => $site->url]
                ],
                'timestamp' => now()->toIso8601String()
            ]]
        ]);
    }
}
