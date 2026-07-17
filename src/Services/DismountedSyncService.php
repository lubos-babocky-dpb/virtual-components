<?php
declare(strict_types=1);
namespace Dpb\VirtualComponents\Services;

use Dpb\VirtualComponents\Repositories\DismountedComponentRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\LazyCollection;

class DismountedSyncService
{
    public function __construct(
        private readonly DismountedComponentRepository $dismountedComponentRepository
    ) {}

    public function getPendingSince(string $since): void
    {
        dd($since);
    }

    public function getPending(): Collection
    {
        return $this->dismountedComponentRepository
            ->findPendingDismounts();
    }

    public function streamPending(): LazyCollection
    {
        return $this->dismountedComponentRepository
            ->streamPendingDismounts();
    }
}