<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaintenanceRequest extends Model
{
    public const PRIORITIES = ['low', 'medium', 'high'];
    public const STATUSES = ['submitted', 'in-progress', 'resolved'];

    protected $fillable = [
        'tenant_id',
        'room_id',
        'description',
        'priority',
        'status',
        'resolution_details',
        'completion_date',
    ];

    protected function casts(): array
    {
        return [
            'completion_date' => 'date',
        ];
    }

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }
}
