<?php

namespace App\Imports;

use App\Models\User;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToCollection;
use Illuminate\Support\Collection;

class PplImport implements ToCollection
{
    public int $success = 0;
    public int $duplicate = 0;
    public int $skipped = 0;

    public function collection(Collection $rows)
{
    dd([
        'rows_raw' => $rows->toArray(),
        'count' => $rows->count(),
    ]);
}

}
