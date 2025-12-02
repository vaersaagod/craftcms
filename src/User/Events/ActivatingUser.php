<?php

declare(strict_types=1);

namespace CraftCms\Cms\User\Events;

use CraftCms\Cms\Element\Elements\User;
use CraftCms\Cms\Shared\Concerns\ValidatableEvent;

/**
 * @event ActivatingUser The event that is triggered before a user is activated.
 *
 * You may set [[$isValid]] to `false` to prevent the user from getting activated.
 */
final class ActivatingUser extends UserEvent
{
    use ValidatableEvent;
}
