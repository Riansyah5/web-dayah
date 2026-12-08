<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class CbtStudentExam extends Model
{
    protected $guarded = ['id'];
    protected $casts = [
        'started_at' => 'datetime', 
        'finished_at' => 'datetime',
        'last_active_at' => 'datetime',
        ];

    public function exam()
    {
        return $this->belongsTo(CbtExam::class, 'cbt_exam_id');
    }

    public function deadline(): Carbon
    {
        $extraMinutes = (int) ($this->extra_minutes ?? 0);
        $durationDeadline = Carbon::parse($this->started_at)
            ->addMinutes((int) $this->exam->duration + $extraMinutes);
        $scheduleDeadline = Carbon::parse($this->exam->end_time);

        // Tambahan waktu pengawas boleh melewati jadwal utama.
        return $extraMinutes > 0 || $durationDeadline->lessThan($scheduleDeadline)
            ? $durationDeadline : $scheduleDeadline;
    }

    public function extraMinutesAfterExtension(int $minutes, Carbon $now): int
    {
        $currentExtra = (int) ($this->extra_minutes ?? 0);
        $durationDeadline = Carbon::parse($this->started_at)
            ->addMinutes((int) $this->exam->duration + $currentExtra);
        // Selisih harus positif: waktu yang sudah lewat diganti sebelum menambah jatah baru.
        $expiredMinutes = $durationDeadline->lessThan($now)
            ? (int) ceil($durationDeadline->diffInSeconds($now, true) / 60)
            : 0;

        return $currentExtra + $expiredMinutes + $minutes;
    }
    public function answers()
    {
        return $this->hasMany(CbtStudentAnswer::class)->orderBy('question_order');
    }

    public function cbtAccount()
    {
        return $this->belongsTo(CbtAccount::class, 'cbt_account_id');
    }
}
