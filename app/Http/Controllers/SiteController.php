<?php
namespace App\Http\Controllers;

use App\Models\Site;
use App\Services\PingService;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function index()
    {
        $sites = Site::latest()->get();
        // Geen 'sites.' ervoor, want het staat niet in een submap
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

        // We sturen de gebruiker terug naar de 'sites.index' route
        return redirect()->route('index')->with('status', 'Site toegevoegd!');
    }

    public function recheckAll(PingService $pingService)
    {
        $sites = Site::all();

        foreach ($sites as $site) {
            $result = $pingService->check($site->url);
            $site->update([
                'is_online' => $result['online'],
                'last_checked_at' => now()
            ]);
        }

        return redirect()->route('index')->with('status', 'Alle sites zijn opnieuw gecontroleerd!');
    }
}
