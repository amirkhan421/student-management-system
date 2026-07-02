<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'first_name', 'last_name', 'roll_no', 'email', 'phone',
        'dob', 'gender', 'address', 'class_id', 'admission_date', 'status', 'photo'
    ];

    public function class()
    {
        return $this->belongsTo(ClassModel::class, 'class_id');
    }
    public function user()
{
    return $this->hasOne(User::class, 'student_id');
}
public function parent()
{
    return $this->hasOne(User::class, 'student_id')->where('role', 'parent');
}
    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }
}