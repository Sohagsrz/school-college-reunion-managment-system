<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HelplineContact extends Model
{
    use HasFactory;

    protected $table = 'helpline_contacts';

    protected $fillable = [
        'name', 'designation', 'mobile', 'facebook_url',
        'area', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
