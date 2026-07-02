<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admission extends Model
{
    protected $fillable = [
        'session', 'class_id', 'first_name', 'last_name', 'dob',
        'gender', 'email', 'phone', 'address', 'father_name',
        'father_phone', 'mother_name', 'previous_school', 'photo',
        'status', 'remarks', 'approved_by', 'approved_at', 'parent_id'
    ];

    protected $casts = [
        'dob' => 'date',
        'approved_at' => 'datetime',
    ];

    public function class()
    {
        return $this->belongsTo(ClassModel::class, 'class_id');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function parent()
    {
        return $this->belongsTo(User::class, 'parent_id');
    }

    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }
}