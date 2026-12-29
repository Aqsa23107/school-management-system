<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fee extends Model
{
    use HasFactory;

    protected $fillable = [
        'receipt_number',
        'student_id',
        'admission_number',
        'class_id',
        'fee_month',
        'academic_year',
        'total_fee',
        'discount',
        'late_fee',
        'paid_amount',
        'remaining_amount',
        'payment_date',
        'payment_method',
        'payment_status',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'total_fee' => 'decimal:2',
            'discount' => 'decimal:2',
            'late_fee' => 'decimal:2',
            'paid_amount' => 'decimal:2',
            'remaining_amount' => 'decimal:2',
            'payment_date' => 'date',
        ];
    }

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function payments()
    {
        return $this->hasMany(FeePayment::class, 'fee_id')->orderByDesc('payment_date');
    }

    public function recalculateBalance(): void
    {
        $totalPayable = max(0, (float) $this->total_fee + (float) $this->late_fee - (float) $this->discount);
        $paid = max(0, (float) $this->paid_amount);
        $remaining = max(0, $totalPayable - $paid);

        $this->remaining_amount = round($remaining, 2);

        if ($remaining <= 0 && ($paid > 0 || $totalPayable == 0)) {
            $this->payment_status = 'Paid';
        } elseif ($paid > 0 && $remaining > 0) {
            $this->payment_status = 'Partial';
        } else {
            $this->payment_status = 'Unpaid';
        }
    }

    public static function generateReceiptNumber(): string
    {
        $year = date('Y');
        $last = static::orderByDesc('id')->first();
        $nextNumber = $last ? $last->id + 1 : 1;

        do {
            $code = 'RCP-' . $year . '-' . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
            $exists = static::where('receipt_number', $code)->exists();
            $nextNumber++;
        } while ($exists);

        return $code;
    }
}
