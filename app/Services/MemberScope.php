<?php

namespace App\Services;

use App\Models\Member;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Auth\Access\AuthorizationException;

class MemberScope
{
    public function constrain(Builder $query, Member $actor): Builder
    {
        $position = $actor->activePosition()->first();
        if (!$position) return $query->whereRaw('1 = 0');

        return match ($position->scope_level) {
            'national' => $query,
            'state' => $query->where('state_id',$position->state_id),
            'lga' => $query->where('lga_id',$position->lga_id),
            'ward' => $query->where('ward_id',$position->ward_id),
            'unit' => $query->where('unit_id',$position->unit_id),
            default => $query->whereRaw('1 = 0'),
        };
    }

    public function assertCanAccess(Member $actor, Member $subject): void
    {
        if (!$this->constrain(Member::query(),$actor)->whereKey($subject->getKey())->exists()) {
            throw new AuthorizationException('You are not authorised to access this member.');
        }
    }
}
