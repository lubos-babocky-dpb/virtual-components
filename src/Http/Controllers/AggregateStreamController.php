<?php

declare(strict_types=1);

namespace Dpb\VirtualComponents\Http\Controllers;

use Dpb\VirtualComponents\Services\DismountedSyncService;
use Generator;
use Illuminate\Routing\Controller;
use Symfony\Component\HttpFoundation\StreamedResponse;

final class AggregateStreamController extends Controller
{
    public function __construct(
        private readonly DismountedSyncService $syncService
    ) {}

    public function __invoke(): StreamedResponse
    {
        $generator = $this->getComponentGenerator();

        return new StreamedResponse(
            function () use ($generator): void {
                if (ob_get_level() > 0) {
                    ob_end_clean();
                }

                $counter = 0;
                foreach ($generator as $arrayData) {
                    if (connection_status() !== CONNECTION_NORMAL) {
                        break;
                    }
                    echo json_encode($arrayData, JSON_THROW_ON_ERROR) . "\n";
                    if(++$counter % 500 === 0) {
                        flush();
                    }
                }
                flush();
            },
            status: 200,
            headers: [
                'Content-Type' => 'application/x-ndjson',
                'Cache-Control' => 'no-cache',
                'X-Accel-Buffering' => 'no',
            ]
        );
    }

    /**
     * @return Generator<int, array<string, mixed>>
     */
    private function getComponentGenerator(): Generator
    {
        yield from $this->syncService->streamPending();
    }
}