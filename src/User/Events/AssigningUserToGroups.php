<?php

declare(strict_types=1);

namespace CraftCms\Cms\User\Events;

use CraftCms\Cms\Shared\Concerns\ValidatableEvent;

final class AssigningUserToGroups
{
    use ValidatableEvent;

    public function __construct(
        public int $userId,
        /** @var int[] */
        public array $groupIds,
        /** @var int[] */
        public array $removedGroupIds,
        /** @var int[] */
        public array $newGroupIds,
    ) {}
}
