<?php

namespace App\Services;

use App\Models\MaintenanceRequest;
use Carbon\Carbon;

class MaintenanceRequestSlaService
{
    //First-response targets in hours.
    protected array $responseTargets = [
        'urgent' => 4,
        'high' => 12,
        'medium' => 24,
        'low' => 72,
    ];

    //Get the first-response target for a request.
    public function getResponseTarget(MaintenanceRequest $request): int
    {
        return $this->responseTargets[$request->priority] ?? 24;
    }

    //Calculate the response deadline.
    public function getResponseDeadline(MaintenanceRequest $request): Carbon
    {
        return $request->created_at->copy()->addHours(
            $this->getResponseTarget($request)
        );
    }


    //Determine whether a request is response overdue.
    public function isResponseOverdue(MaintenanceRequest $request): bool
    {
        //Acknowledged requests are no longer awaiting first response.
        if ($request->first_response_at !== null) {
            return false;
        }

        //Closed requests should not be treated as awaiting a response.
        if ($request->status === 'closed') {
            return false;
        }

        return now()->greaterThan($this->getResponseDeadline($request));
    }

    
    //Calculate remaining time before the response deadline.
    public function getRemainingResponseHours(
        MaintenanceRequest $request
    ): float {
        if ($request->first_response_at !== null) {
            return 0;
        }

        $remainingSeconds = now()->diffInSeconds(
            $this->getResponseDeadline($request),
            false
        );

        return round($remainingSeconds / 3600, 2);
    }
}