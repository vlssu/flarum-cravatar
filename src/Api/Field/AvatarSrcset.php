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
 * Cravatar images are served in a single size, so the `avatarSrcset` field must
 * not expose the srcset of an uploaded avatar (or of another driver) when a
 * Cravatar is being used.
 */
class AvatarSrcset
{
    public function __construct(
        protected Cravatar $cravatar
    ) {
    }

    public function __invoke(Attribute $field): Attribute
    {
        return $field->get(function (User $user) {
            if ($this->cravatar->shouldUseFor($user)) {
                return null;
            }

            return $user->getAttribute('avatar_srcset');
        });
    }
}
