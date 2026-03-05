<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'number', 'sale_id', 'customer_id',
        'issue_date', 'due_date', 'total', 'status', 'notes',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'due_date'   => 'date',
        'total'      => 'decimal:2',
    ];

    public function sale()     { return $this->belongsTo(Sale::class); }
    public function customer() { return $this->belongsTo(Customer::class); }

    public static function generateNumber(): string
    {
        $prefix = 'FAC-' . date('Y') . '-';
        $last = self::where('number', 'like', $prefix . '%')->latest()->first();
        $next = $last ? ((int) substr($last->number, -5)) + 1 : 1;
        return $prefix . str_pad($next, 5, '0', STR_PAD_LEFT);
    }

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'paid'      => 'success',
            'sent'      => 'info',
            'draft'     => 'secondary',
            'cancelled' => 'danger',
            default     => 'secondary',
        };
    }
}