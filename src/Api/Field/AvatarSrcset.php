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

use Flarum\Api\Schema\Str;
use Flarum\User\User;
use Vlssu\Cravatar\Cravatar;

/**
 * Cravatar images are served at multiple pixel densities, so the `avatarSrcset`
 * field must be replaced along with `avatarUrl`; otherwise the browser would
 * keep using the srcset of an uploaded avatar.
 */
class AvatarSrcset
{
    public function __construct(
        protected Cravatar $cravatar
    ) {
    }

    public function __invoke(Str $field): Str
    {
        return $field->get(function (User $user) {
            if ($this->cravatar->shouldUseFor($user)) {
                return $this->cravatar->getSrcsetForUser($user);
            }

            return $user->avatar_srcset;
        });
    }
}
