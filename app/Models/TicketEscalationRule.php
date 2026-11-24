<?php

namespace App\Models;

use App\Enums\TicketPriority;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TicketEscalationRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'priority', 'category', 'escalate_after_minutes', 'target_role', 'is_active',
    ];

    protected $casts = [
        'priority' => TicketPriority::class,
        'escalate_after_minutes' => 'integer',
        'is_active' => 'boolean',
    ];

    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'escalation_rule_id');
    }

    public function getScopeLabelAttribute(): string
    {
        return $this->category !== '' ? "{$this->priority->label()} / {$this->category}" : "{$this->priority->label()} / Todas as categorias";
    }
}
