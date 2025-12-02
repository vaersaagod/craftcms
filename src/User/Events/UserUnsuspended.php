<?php

declare(strict_types=1);

namespace CraftCms\Cms\User\Events;

use CraftCms\Cms\Element\Elements\User;

/**
 * @event UserUnsuspended The event that is triggered after a user is unsuspended.
 */
final class UserUnsuspended extends UserEvent {}
