<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = [
        'teacher_id',
        'full_name',
        'father_name',
        'gender',
        'date_of_birth',
        'email',
        'phone_number',
        'address',
        'qualification',
        'specialization',
        'experience',
        'joining_date',
        'salary',
        'profile_picture',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'joining_date' => 'date',
            'salary' => 'decimal:2',
        ];
    }

    public function classes()
    {
        return $this->hasMany(SchoolClass::class, 'teacher_id');
    }

    public static function generateTeacherId(): string
    {
        $last = static::orderByDesc('id')->first();
        $nextNumber = $last ? $last->id + 1 : 1;

        do {
            $code = 'TCH-' . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
            $exists = static::where('teacher_id', $code)->exists();
            $nextNumber++;
        } while ($exists);

        return $code;
    }
}
