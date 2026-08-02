<?php

namespace App\Observers;

use App\Models\Violation;

class ViolationObserver
{
    /**
     * Handle the Violation "created" event.
     */
    public function created(Violation $violation): void
    {
        \App\Models\ViolationAudit::create([
            'violation_id' => $violation->id,
            'user_id' => \Illuminate\Support\Facades\Auth::id() ?? $violation->user_id,
            'action' => 'created',
            'old_values' => null,
            'new_values' => $violation->getAttributes(),
        ]);
    }

    /**
     * Handle the Violation "updated" event.
     */
    public function updated(Violation $violation): void
    {
        $oldValues = [];
        $newValues = [];

        foreach ($violation->getDirty() as $key => $value) {
            $oldValues[$key] = $violation->getOriginal($key);
            $newValues[$key] = $value;
        }

        if (empty($newValues)) {
            return;
        }

        $action = 'updated';
        if (isset($newValues['status']) && $newValues['status'] === 'cancelled') {
            $action = 'cancelled';
        }

        \App\Models\ViolationAudit::create([
            'violation_id' => $violation->id,
            'user_id' => \Illuminate\Support\Facades\Auth::id() ?? (isset($newValues['cancelled_by']) ? $newValues['cancelled_by'] : null),
            'action' => $action,
            'old_values' => $oldValues,
            'new_values' => $newValues,
        ]);
    }

    /**
     * Handle the Violation "deleted" event.
     */
    public function deleted(Violation $violation): void
    {
        \App\Models\ViolationAudit::create([
            'violation_id' => $violation->id,
            'user_id' => \Illuminate\Support\Facades\Auth::id(),
            'action' => 'deleted',
            'old_values' => $violation->getAttributes(),
            'new_values' => null,
        ]);
    }

    /**
     * Handle the Violation "restored" event.
     */
    public function restored(Violation $violation): void
    {
        \App\Models\ViolationAudit::create([
            'violation_id' => $violation->id,
            'user_id' => \Illuminate\Support\Facades\Auth::id(),
            'action' => 'restored',
            'old_values' => null,
            'new_values' => $violation->getAttributes(),
        ]);
    }

    /**
     * Handle the Violation "force deleted" event.
     */
    public function forceDeleted(Violation $violation): void
    {
    //
    }
}