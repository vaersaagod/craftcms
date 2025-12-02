<?php

declare(strict_types=1);

namespace CraftCms\Cms\User\Events;

use CraftCms\Cms\Element\Elements\User;

/**
 * @event UserUnlocked The event that is triggered after a user is unlocked.
 */
final class UserUnlocked extends UserEvent {}
