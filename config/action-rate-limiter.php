<?php

return [

    /**
     * Maximum number of allowed attempts within the decay period.
     */
    'max_attempts' => 10,

    /**
     * Number of seconds before the attempt counter is reset.
     */
    'decay_seconds' => 60,

    /**
     * Scope used to isolate rate limit buckets.
     */
    'scope' => 'action-rate-limiter'
];
