<?php
declare(strict_types=1);
namespace Dpb\VirtualComponents\Services;

use Dpb\VirtualComponents\Repositories\DismountedComponentRepository;
use Illuminate\Support\Collection;

class DismountedSyncService
{
    public function __construct(
        private readonly DismountedComponentRepository $dismountedComponentRepository
    ) {}

    public function sync(): void
    {


    }

    public function getPending(): Collection
    {
        return $this->dismountedComponentRepository
            ->findPendingDismounts();
    }
}