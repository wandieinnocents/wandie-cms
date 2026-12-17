<?php

namespace App\Http\Controllers\Api\V1\Resources;

use App\Http\Controllers\Api\V1\ContentApiController;
use App\Services\Website\Resources\ResourceService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * /api/v1/resources: logic in ResourceService. Also:
 *   GET /api/v1/resources/{slug|id}/download   the file itself; adds one to download_count
 */
class ResourceController extends ContentApiController
{
    protected string $service = ResourceService::class;

    public function download(Request $request, ResourceService $resources, string $key): BinaryFileResponse
    {
        $found = $resources->file($key);
        abort_unless($found, 404, 'This file was not found.');
        [$record, $path] = $found;

        // Count each download once: not a HEAD check, nor the later parts of a file fetched in pieces.
        if ($request->isMethod('GET') && preg_match('/^(bytes=0-.*)?$/', (string) $request->header('Range'))) {
            $resources->countDownload($record);
        }

        $response = response()->download($path, $record->downloadName($path));
        $response->headers->set('Cache-Control', 'no-store, private');    // a cached copy would not be counted

        return $response;
    }
}
