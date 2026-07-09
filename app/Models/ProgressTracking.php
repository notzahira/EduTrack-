<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgressTracking extends Model
{
    protected $table = 'progress_trackings';
    protected $primaryKey = 'progress_id';

    protected $fillable = [
        'iep_id', 'teacher_id', 'progress_date', 'achievement_level', 'remarks',
    ];

    public function iep()
    {
        return $this->belongsTo(Iep::class, 'iep_id', 'iep_id');
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id', 'teacher_id');
    }

    public static function addProgress(array $data): self
    {
        return self::create($data);
    }

    public function editProgress(array $data)
    {
        $this->update($data);
        return $this;
    }

    public function deleteProgress()
    {
        return $this->delete();
    }

    public static function viewProgress($iepId)
    {
        return self::where('iep_id', $iepId)->orderByDesc('progress_date')->get();
    }
}
