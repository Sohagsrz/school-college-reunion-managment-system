<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    use HasFactory;

    protected static function booted()
    {
        static::creating(function ($registration) {
            if (!$registration->reg_no) {
                $registration->reg_no = static::generateRegNo();
            }
        });
    }


    protected $fillable = [
        'reg_no', 'name', 'name_bn', 'father_name', 'mother_name',
        'gender', 'latest_qualification',
        'class_group', 'passing_year', 'batch', 'current_profession',
        'current_employer', 'mobile', 'email', 'nid', 'blood_group',
        'district', 'upazila', 'address', 'photo_path', 'photo_url',
        'tshirt_size', 'accompany_count', 'registration_fee',
        'payment_method', 'payment_trx_id', 'payment_status',
        'payment_amount', 'payment_date', 'verified_at', 'verified_by',
        'is_active', 'remarks', 'registration_type', 'sender_number',
    ];

    protected $casts = [
        'passing_year' => 'integer',
        'accompany_count' => 'integer',
        'registration_fee' => 'decimal:2',
        'payment_amount' => 'decimal:2',
        'payment_date' => 'datetime',
        'verified_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    // Scopes
    public function scopePaid($query)
    {
        return $query->whereIn('payment_status', ['paid', 'verified']);
    }

    public function scopeVerified($query)
    {
        return $query->where('payment_status', 'verified');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Generate registration number
    public static function generateRegNo(): string
    {
        $year = date('Y');
        $prefix = 'DSKUMB-' . $year . '-';
        $last = static::where('reg_no', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->value('reg_no');

        if ($last) {
            $num = intval(substr($last, strlen($prefix))) + 1;
        } else {
            $num = 1;
        }

        return $prefix . str_pad($num, 4, '0', STR_PAD_LEFT);
    }

    // Get photo display URL
    public function getPhotoDisplayUrlAttribute(): ?string
    {
        if ($this->photo_path) {
            return asset('storage/' . $this->photo_path);
        }
        return $this->photo_url;
    }

    // Verifier relationship
    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
