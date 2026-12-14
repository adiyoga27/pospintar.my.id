<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\Import;

/**
 * Empty import used with Excel::toArray() to read sheets as raw arrays
 * (maatwebsite/excel 4.x no longer accepts [] as the import argument).
 */
class RawArrayImport implements Import
{
}
