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

use Flarum\Api\Schema;
use Flarum\User\User;
use Tobyz\JsonApiServer\Schema\Field\Field;
use Vlssu\Cravatar\Cravatar;

/**
 * Exposes a `cravatar` boolean attribute on the user resource, telling the
 * frontend whether the avatar shown for that user comes from Cravatar.
 */
class CravatarAttribute
{
    public function __construct(
        protected Cravatar $cravatar
    ) {
    }

    /**
     * @return Field[]
     */
    public function __invoke(): array
    {
        return [
            Schema\Boolean::make('cravatar')
                ->get(fn (User $user) => $this->cravatar->shouldUseFor($user)),
        ];
    }
}
