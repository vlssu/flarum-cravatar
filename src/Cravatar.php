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

use Flarum\Http\UrlGenerator;
use Flarum\Settings\SettingsRepositoryInterface;
use Flarum\User\User;

class Cravatar
{
    /**
     * Pixel size for each pixel density, matching the 100/200/300px variants
     * core generates for uploaded avatars.
     */
    public const SIZES = [1 => 100, 2 => 200, 3 => 300];

    /**
     * Cravatar base url.
     */
    private string $publicBaseUrl = 'https://cravatar.cn/avatar/';

    private SettingsRepositoryInterface $settings;

    private UrlGenerator $url;

    public function __construct(SettingsRepositoryInterface $settings, UrlGenerator $url)
    {
        $this->settings = $settings;
        $this->url = $url;
    }

    /**
     * Whether the given user should be displayed with a Cravatar.
     */
    public function shouldUseFor(User $user): bool
    {
        if ((bool) $this->settings->get('vlssu-cravatar.allow-user-toggle')) {
            // When user toggling is allowed, the user's own choice wins.
            return (bool) $user->getPreference('vlssu-cravatar.use', true);
        }

        // Otherwise fall back to the legacy behavior: use Cravatar when the user
        // has no avatar, or when replacing uploaded avatars is enabled.
        return empty($user->avatar_url)
            || (bool) $this->settings->get('vlssu-cravatar.replace-flarum-custom');
    }

    /**
     * Get the Cravatar url for the given user.
     */
    public function forUser(User $user, int $size = self::SIZES[1]): string
    {
        if ((bool) $this->settings->get('vlssu-cravatar.proxy')) {
            $url = $this->url->to('api')->route('vlssu.cravatar.image', ['id' => $user->id]);

            return $size === self::SIZES[1] ? $url : $url.'?'.http_build_query(['s' => $size]);
        }

        return $this->buildUrl($user->email, $size);
    }

    /**
     * Get a HiDPI srcset of Cravatar urls for the given user.
     */
    public function getSrcsetForUser(User $user): string
    {
        $entries = [];

        foreach (self::SIZES as $density => $size) {
            $entries[] = $this->forUser($user, $size)." {$density}x";
        }

        return implode(', ', $entries);
    }

    /**
     * Get the Cravatar url for the given user id.
     *
     * @deprecated Use forUser() instead, it doesn't need an extra query.
     */
    public function getForUser(int $id): string
    {
        return $this->forUser(User::findOrFail($id));
    }

    /**
     * Get the Cravatar url of a user, ignoring the proxy setting.
     */
    public function getRemote(int $id, int $size = self::SIZES[1]): string
    {
        return $this->buildUrl(User::findOrFail($id)->email, $size);
    }

    /**
     * Build the remote Cravatar url for the given email address.
     */
    public function buildUrl(string $email, int $size = self::SIZES[1]): string
    {
        $url = $this->publicBaseUrl;
        $url .= md5(strtolower(trim($email)));
        $url .= '.png';
        $url .= $this->getUrlParameters($size);

        return $url;
    }

    /**
     * Build the query string of the Cravatar url.
     */
    private function getUrlParameters(int $size): string
    {
        $build = array_filter([
            's' => (string) $size,
            'd' => $this->settings->get('vlssu-cravatar.default'),
            'r' => $this->settings->get('vlssu-cravatar.rating'),
            'forcedefault' => (bool) $this->settings->get('vlssu-cravatar.force-default') ? 'y' : null,
        ]);

        return '?'.http_build_query($build);
    }
}
