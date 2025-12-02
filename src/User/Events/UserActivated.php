<?php

declare(strict_types=1);

namespace CraftCms\Cms\User\Events;

use CraftCms\Cms\Element\Elements\User;

/**
 * @event UserActivated The event that is triggered after a user is activated.
 */
final class UserActivated extends UserEvent {}
