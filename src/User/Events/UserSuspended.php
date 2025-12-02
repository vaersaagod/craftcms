<?php

declare(strict_types=1);

namespace CraftCms\Cms\User\Events;

use CraftCms\Cms\Element\Elements\User;

/**
 * @event UserSuspended The event that is triggered after a user is suspended.
 */
final class UserSuspended extends UserEvent {}
