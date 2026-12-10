<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use App\Services\Website\ProgrammeService;

/**
 * Public programme pages, built from Website Content > Programs in the admin.
 * Only active programmes are shown, in their display order.
 *
 * The service is passed to each action (not the constructor) so every request gets
 * its own copy, even on servers that keep the controller between requests.
 */
class ProgrammeController extends Controller
{
    public function index(ProgrammeService $programmes)
    {
        return view('frontend.pages_frontend.programmes', [
            'programmes' => $programmes->list(),
        ]);
    }

    public function show(string $slug, ProgrammeService $programmes)
    {
        $programme = $programmes->findBySlug($slug);

        if (! $programme) {
            $newSlug = $programmes->replacementSlug($slug);
            abort_unless($newSlug, 404);

            return redirect()->route('programmes.show', $newSlug, 301);
        }

        return view('frontend.pages_frontend.programme', [
            'programme' => $programme,
            'related' => $programmes->related($programme),
        ]);
    }
}
