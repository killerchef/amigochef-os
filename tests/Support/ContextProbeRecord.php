<?php

namespace Tests\Support;

use App\Models\Concerns\BelongsToInventoryContext;
use Illuminate\Database\Eloquent\Model;

class ContextProbeRecord extends Model
{
    use BelongsToInventoryContext;

    protected $table = 'context_probe_records';

    protected $guarded = [];
}
