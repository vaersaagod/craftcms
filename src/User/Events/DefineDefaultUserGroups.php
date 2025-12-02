<?php

declare(strict_types=1);

namespace CraftCms\Cms\User\Events;

use CraftCms\Cms\Element\Elements\User;

final class DefineDefaultUserGroups
{
    public function __construct(
        public User $user,
        /** @var \CraftCms\Cms\User\Data\UserGroup[] */
        public array $userGroups,
    ) {}
}
