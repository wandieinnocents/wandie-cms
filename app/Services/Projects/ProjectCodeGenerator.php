<?php

namespace App\Services\Projects;

use App\Models\Project;

class ProjectCodeGenerator
{
    public function generate(): string
    {
        $nextId = (int) (Project::withTrashed()->max('id')) + 1;

        return 'PRJ-'.str_pad((string) $nextId, 6, '0', STR_PAD_LEFT);
    }
}
