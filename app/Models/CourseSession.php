<?php

namespace App\Models;

use App\Enums\CourseSessionStatusEnum;
use Database\Factories\CourseSessionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use LogicException;

/**
 * @property int $id
 * @property int $course_id
 * @property int $created_by
 * @property string|null $zoom_meeting_id
 * @property string|null $zoom_join_url
 * @property string|null $zoom_start_url
 * @property Carbon $starts_at
 * @property int $duration
 * @property CourseSessionStatusEnum $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['course_id', 'created_by', 'zoom_meeting_id', 'zoom_join_url', 'zoom_start_url', 'starts_at', 'duration', 'status'])]
class CourseSession extends Model
{
    /** @use HasFactory<CourseSessionFactory> */
    use HasFactory;

    protected $attributes = [
        'status' => CourseSessionStatusEnum::Scheduled->value,
    ];

    protected $hidden = ['zoom_join_url', 'zoom_start_url'];

    protected static function booted(): void
    {
        static::deleting(function (CourseSession $courseSession): void {
            if ($courseSession->status === CourseSessionStatusEnum::Completed) {
                throw new LogicException('Completed course sessions cannot be deleted.');
            }
        });
    }

    /**
     * @return BelongsTo<Course, $this>
     */
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'duration' => 'integer',
            'status' => CourseSessionStatusEnum::class,
        ];
    }
}
