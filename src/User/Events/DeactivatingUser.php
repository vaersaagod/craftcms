<?php

declare(strict_types=1);

namespace CraftCms\Cms\User\Events;

use CraftCms\Cms\Element\Elements\User;
use CraftCms\Cms\Shared\Concerns\ValidatableEvent;

/**
 * @event DeactivatingUser The event that is triggered before a user is deactivated.
 *
 * You may set [[$isValid]] to `false` to prevent the user from getting deactivated.
 */
final class DeactivatingUser extends UserEvent
{
    use ValidatableEvent;
}
