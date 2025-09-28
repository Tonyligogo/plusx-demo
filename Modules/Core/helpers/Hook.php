<?php

namespace Modules\Core\Helpers;

class Hook
{
    /**
     * Stores all registered hooks.
     */
    protected static array $hooks = [];

    /**
     * Register a new hook callback.
     *
     * @param string $hookName
     * @param callable $callback
     */
    public static function add(string $hookName, callable $callback)
    {
        if (!isset(static::$hooks[$hookName])) {
            static::$hooks[$hookName] = [];
        }

        static::$hooks[$hookName][] = $callback;
    }

    /**
     * Execute all callbacks for a hook.
     *
     * @param string $hookName
     * @param mixed ...$params
     * @return string|null
     */
    public static function run($hookName, ...$params)
    {
        $results = [];
        if (!isset(self::$hooks[$hookName])) {
            return null; // Always return an empty array if no hook registered
        }

        foreach (self::$hooks[$hookName] as $callback) {
            $response = call_user_func_array($callback, $params);

            // If the callback returns an array, merge it
            if ($response !== null) {
                $results[] = $response;
            }
        }

        // 🔹 Decide what to return based on type
        if (empty($results)) {
            return null;
        }

        // If all results are arrays → merge them
        if (collect($results)->every(fn($r) => is_array($r))) {
            return array_merge(...$results);
        }

        // Otherwise → concatenate as strings
        return implode('', $results);
    }
}
