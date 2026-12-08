<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Viewing extends Model
{
    public const SLOTS = ['09:00', '10:30', '13:00', '14:30', '16:00'];
    public const STATUSES = ['pending' => 'Menunggu konfirmasi', 'confirmed' => 'Terjadwal', 'done' => 'Selesai', 'cancelled' => 'Dibatalkan'];
    public const TONES = ['pending' => 'warn', 'confirmed' => 'brand', 'done' => 'ok', 'cancelled' => 'neutral'];
    public const ACTIVE = ['pending', 'confirmed'];

    protected $fillable = ['listing_id', 'user_id', 'date', 'time', 'phone', 'note', 'status', 'agent_note', 'created_at'];

    protected function casts(): array
    {
        return ['date' => 'date'];
    }

    public function listing(): BelongsTo
    {
        return $this->belongsTo(Listing::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function startsAt(): Carbon
    {
        return $this->date->copy()->setTimeFromTimeString($this->time);
    }
}
