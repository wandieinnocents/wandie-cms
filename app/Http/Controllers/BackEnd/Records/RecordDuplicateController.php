<?php

namespace App\Http\Controllers\BackEnd\Records;

use App\Http\Controllers\Controller;
use App\Services\Records\RecordDuplicator;
use Illuminate\Support\Facades\Log;

/** The copy icon on admin lists: duplicates one record and opens the copy for editing. */
class RecordDuplicateController extends Controller
{
    public function __invoke(RecordDuplicator $duplicator, string $resource, int $id)
    {
        $config = $duplicator->config($resource);
        abort_unless($config, 404);
        abort_unless(auth()->user()->can($config['permission']), 403);

        try {
            $copy = $duplicator->duplicate($resource, $id);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            abort(404);
        } catch (\Throwable $e) {
            Log::error("Duplicating {$resource} #{$id} failed: ".$e->getMessage());

            return back()->with('messagedelete', 'The record could not be duplicated. Please try again.');
        }

        $message = 'Record duplicated. You are now editing the copy.'
            .($resource === 'products' ? ' It is inactive with no stock until you change that.' : '');

        return redirect()->route($config['edit'], $copy->getKey())->with('messagesave', $message);
    }
}
