<?php

declare(strict_types=1);

namespace Dpb\VirtualComponents\Http\Controllers;

use Carbon\CarbonImmutable;
use Dpb\VirtualComponents\Services\DismountedSyncService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

final class AggregateSyncController extends Controller
{
    public function __construct(
        private readonly DismountedSyncService $syncService
    ) {}

    public function __invoke(
        Request $request
    ): JsonResponse {
        $since = CarbonImmutable::parse($request->query('since'));
        dd($since->toDateTimeString());
        return response()->json(
            $this->syncService->getPendingSince(
                since: $request->query('since')
            )
        );
    }
}