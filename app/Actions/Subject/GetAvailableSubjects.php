<?php

namespace App\Actions\Subject;

use App\Enums\SubjectStatusEnum;
use App\Models\Subject;
use Illuminate\Database\Eloquent\Collection;

class GetAvailableSubjects
{
    /**
     * @return Collection<int, Subject>
     */
    public function handle(): Collection
    {
        return Subject::query()
            ->with(['courses' => function ($query): void {
                $query
                    ->where('status', SubjectStatusEnum::Active)
                    ->with('teacher')
                    ->latest();
            }])
            ->withCount(['courses' => function ($query): void {
                $query->where('status', SubjectStatusEnum::Active);
            }])
            ->orderBy('name')
            ->get();
    }
}
