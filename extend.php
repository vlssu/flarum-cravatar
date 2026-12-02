<?php

/*
 * This file is part of vlssu/flarum-cravatar.
 *
 * Copyright (c) 2018 - 2026 Vlssu.
 *
 * For the full copyright and license information, please view the LICENSE.md
 * file that was distributed with this source code.
 */

namespace Vlssu\Cravatar;

use Flarum\Api\Resource\UserResource;
use Flarum\Extend;
use Vlssu\Cravatar\Api\Controllers\GetCravatarImageController;
use Vlssu\Cravatar\Api\Field\AvatarSrcset;
use Vlssu\Cravatar\Api\Field\AvatarUrl;
use Vlssu\Cravatar\Api\Field\CravatarAttribute;
use Vlssu\Cravatar\Provider\CravatarProvider;

return [
    (new Extend\Frontend('forum'))
        ->js(__DIR__.'/js/dist/forum.js')
        ->css(__DIR__.'/resources/less/forum.less'),

    (new Extend\Frontend('admin'))
        ->js(__DIR__.'/js/dist/admin.js')
        ->css(__DIR__.'/resources/less/admin.less'),

    // Note: the path must not end with a static file extension (e.g. `.jpg`),
    // otherwise nginx serves the request with its static asset location block
    // and never forwards it to PHP. The controller sets the content type.
    (new Extend\Routes('api'))
        ->get(
            '/users/{id}/cravatar',
            'vlssu.cravatar.image',
            GetCravatarImageController::class
        ),

    new Extend\Locales(__DIR__.'/resources/locale'),

    (new Extend\ServiceProvider())
        ->register(CravatarProvider::class),

    // Flarum 2.0 only keeps preferences that have been registered, and only
    // registered keys can be saved through the API.
    (new Extend\User())
        ->registerPreference('vlssu-cravatar.use', null, true),

    // Flarum 2.0 replaced the ApiSerializer extender with ApiResource.
    // The avatar url / srcset fields of the user resource are modified in place,
    // and a `cravatar` boolean attribute is exposed so the frontend knows whether
    // the displayed avatar comes from Cravatar.
    (new Extend\ApiResource(UserResource::class))
        ->field('avatarUrl', AvatarUrl::class)
        ->field('avatarSrcset', AvatarSrcset::class)
        ->fields(CravatarAttribute::class),

    (new Extend\Settings())
        ->default('vlssu-cravatar.default', 'mp')
        ->default('vlssu-cravatar.rating', 'g')
        ->default('vlssu-cravatar.proxy', false)
        ->default('vlssu-cravatar.force-default', false)
        ->default('vlssu-cravatar.replace-flarum-custom', false)
        ->default('vlssu-cravatar.allow-user-toggle', false)
        ->serializeToForum('vlssu-cravatar.allow-user-toggle', 'vlssu-cravatar.allow-user-toggle', 'boolval'),
];
