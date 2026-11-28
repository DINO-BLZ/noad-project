<?php

namespace App\Http\Controllers;

use App\Actions\Drops\RequestWhitelistAction;
use App\Models\Drop;
use App\Services\AlgeriaShippingService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class WhitelistController extends Controller
{
    public function index()
    {
        $applications = auth()->user()
            ->dropWhitelists()
            ->with('drop')
            ->latest()
            ->get();

        $drops = Drop::query()
            ->where('end_date', '>=', now())
            ->orderBy('start_date')
            ->get()
            ->filter(fn (Drop $drop) => ! $drop->isEnded())
            ->values();

        $wilayas = (new AlgeriaShippingService())->all();

        return view('whitelist.index', compact('applications', 'drops', 'wilayas'));
    }

    public function store(Request $request, RequestWhitelistAction $requestWhitelist)
    {
        $wilayaNames = (new AlgeriaShippingService())->getWilayaNames();

        $validated = $request->validate([
            'drop_id' => ['required', 'integer', 'exists:drops,id'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'wilaya' => ['required', 'string', 'max:100', Rule::in($wilayaNames)],
            'preferred_size' => ['required', 'string', Rule::in(['S', 'M', 'L', 'XL', 'XXL'])],
            'motivation' => ['nullable', 'string', 'max:2000'],
            'terms_whitelist' => ['accepted'],
        ]);

        $drop = Drop::findOrFail($validated['drop_id']);
        $this->authorize('request', $drop);

        $result = $requestWhitelist->execute($request->user(), $drop, [
            'full_name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'wilaya' => $validated['wilaya'],
            'preferred_size' => $validated['preferred_size'],
            'motivation' => $validated['motivation'] ?? null,
            'terms_accepted' => true,
        ]);

        return back()->with($result['type'], $result['message']);
    }
}
