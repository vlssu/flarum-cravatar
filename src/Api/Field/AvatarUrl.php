<?php

/*
 * This file is part of vlssu/flarum-cravatar.
 *
 * Copyright (c) 2018 - 2026 Vlssu.
 *
 * For the full copyright and license information, please view the LICENSE.md
 * file that was distributed with this source code.
 */

namespace Vlssu\Cravatar\Api\Field;

use Flarum\User\User;
use Tobyz\JsonApiServer\Schema\Field\Attribute;
use Vlssu\Cravatar\Cravatar;

/**
 * Replaces the `avatarUrl` field of the user resource with the Cravatar url
 * when the user should be displayed with one.
 */
class AvatarUrl
{
    public function __construct(
        protected Cravatar $cravatar
    ) {
    }

    public function __invoke(Attribute $field): Attribute
    {
        return $field->get(function (User $user) {
            if ($this->cravatar->shouldUseFor($user)) {
                return $this->cravatar->forUser($user);
            }

            // Fall back to the uploaded avatar, or to whatever avatar driver the
            // forum is using (null when there is none). The `avatar_url`
            // accessor of the user model handles both cases.
            return $user->getAttribute('avatar_url');
        });
    }
}
