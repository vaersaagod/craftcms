<?php

declare(strict_types=1);

namespace CraftCms\Cms\User\Events;

/**
 * @event ApplyingUserGroupDelete The event that is triggered before a user group delete is applied to the database.
 */
final class ApplyingUserGroupDelete extends UserEvent {}
