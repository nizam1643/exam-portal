<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class StudySubject extends Model
{
    use HasUuids;

    protected $table = 'study_subjects';

    protected $fillable = [
        'name',
        'code',
        'description',
        'lecturer_id',
    ];
    
    public function lecturer()
    {
        return $this->belongsTo(User::class, 'lecturer_id', 'id');
    }

    public function setLecturerIdAttribute($value)
    {
        $user = User::find($value);

        if (! $user || ! $user->hasRole('lecturer')) {
            throw new \InvalidArgumentException("The user must have the lecturer role.");
        }

        $this->attributes['lecturer_id'] = $value;
    }

    public function classes()
    {
        return $this->belongsToMany(
            StudyClass::class,
            'class_subject',
            'subject_id',
            'class_id'
        );
    }

    public function exams()
    {
        return $this->hasMany(Exam::class, 'subject_id', 'id');
    }
}
