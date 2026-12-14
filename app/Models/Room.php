<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['room_type_id', 'number', 'floor'])]
class Room extends Model
{
    use SoftDeletes;

    public function roomType(): BelongsTo
    {
        return $this->belongsTo(RoomType::class);
    }
}
