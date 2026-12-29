<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'admission_number',
        'student_name',
        'father_name',
        'gender',
        'date_of_birth',
        'student_email',
        'contact_number',
        'guardian_contact',
        'address',
        'profile_picture',
        'admission_date',
        'class_id',
        'previous_class',
        'section',
        'previous_school',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'admission_date' => 'date',
        ];
    }

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function fees()
    {
        return $this->hasMany(Fee::class, 'student_id');
    }

    public static function generateAdmissionNumber(): string
    {
        $year = date('Y');
        $last = static::orderByDesc('id')->first();
        $nextNumber = $last ? $last->id + 1 : 1;

        do {
            $code = 'ADM-' . $year . '-' . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
            $exists = static::where('admission_number', $code)->exists();
            $nextNumber++;
        } while ($exists);

        return $code;
    }
}
