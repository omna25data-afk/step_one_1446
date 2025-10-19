<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notary extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'second_name', 
        'third_name',
        'fourth_name',
        'family_name',
        'birth_place',
        'birth_date',
        'id_type',
        'id_number',
        'id_issue_date',
        'id_issue_place',
        'job',
        'workplace',
        'qualification',
        'address',
        'villages_coverage',
        'districts_coverage',
        'phone_number',
        'ministerial_decision_number',
        'decision_date',
        'license_card_number',
        'license_date',
        'license_expiry_date',
        'electronic_card_number',
        'electronic_card_issue_date',
        'electronic_card_expiry_date',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'id_issue_date' => 'date',
        'decision_date' => 'date',
        'license_date' => 'date',
        'license_expiry_date' => 'date',
        'electronic_card_issue_date' => 'date',
        'electronic_card_expiry_date' => 'date',
    ];

    /**
     * الحصول على الاسم الكامل للأمين
     */
    public function getFullNameAttribute()
    {
        $names = array_filter([
            $this->first_name,
            $this->second_name,
            $this->third_name,
            $this->fourth_name,
            $this->family_name
        ]);
        
        return implode(' ', $names);
    }
}
