<?php

declare(strict_types=1);

namespace CraftCms\Cms\User\Events;

use CraftCms\Cms\Element\Elements\User;
use CraftCms\Cms\Shared\Concerns\ValidatableEvent;

/**
 * @event UserAssignedToDefaultGroups The event that is triggered after a user is assigned to the default user group.
 */
final class UserAssignedToDefaultGroups
{
    use ValidatableEvent;

    public function __construct(
        public User $user,
        /** @var \CraftCms\Cms\User\Data\UserGroup[] */
        public array $userGroups,
    ) {}
}
