<?php

declare(strict_types=1);

namespace CraftCms\Cms\User\Events;

use CraftCms\Cms\Element\Elements\User;
use CraftCms\Cms\Shared\Concerns\ValidatableEvent;

final class UnsuspendingUser
{
    use ValidatableEvent;

    public function __construct(
        public User $user,
    ) {}
}
