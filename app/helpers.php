<?php

if (!function_exists('activeRoute')) {
    /**
     * Return 'active' class if current route matches the given route
     *
     * @param string|array $route Route name(s) or URL(s) to check
     * @param string $activeClass Class to return when active (default: 'active')
     * @return string
     */
    function activeRoute($route, $activeClass = 'active')
    {
        $currentRouteName = request()->route() ? request()->route()->getName() : '';
        $currentUrl = request()->url();

        if (is_array($route)) {
            foreach ($route as $r) {
                if ($currentRouteName === $r || $currentUrl === $r) {
                    return $activeClass;
                }
            }
            return '';
        }

        // Check if it matches route name
        if ($currentRouteName === $route) {
            return $activeClass;
        }

        // Check if it matches URL
        if ($currentUrl === $route) {
            return $activeClass;
        }

        return '';
    }
}

if (!function_exists('activeRouteUrl')) {
    /**
     * Return 'active' class if current URL matches the given URL
     *
     * @param string $url URL to check
     * @param string $activeClass Class to return when active (default: 'active')
     * @return string
     */
    function activeRouteUrl($url, $activeClass = 'active')
    {
        return request()->is($url) ? $activeClass : '';
    }
}

if (!function_exists('isActiveRoute')) {
    /**
     * Check if the current route matches the given route
     *
     * @param string|array $route Route name(s) to check
     * @return bool
     */
    function isActiveRoute($route)
    {
        if (is_array($route)) {
            return in_array(request()->route()->getName(), $route);
        }

        return request()->route()->getName() === $route;
    }
}
