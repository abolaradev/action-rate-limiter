# Action Rate Limiter

Action Rate Limiter is a lightweight Laravel package built on top of Laravel's native Rate Limiter. It allows you to control the execution of application actions using configurable attempt limits and decay durations.

## Installation

Install the package via Composer:

```bash
composer require abolaradev/action-rate-limiter
```

## Configuration

Publish the package configuration file:

```bash
php artisan vendor:publish --tag='action-rate-limiter-config'
```

This will publish the configuration file to `config/action-rate-limiter.php`, where you can define the default maximum attempts and decay duration.

## Usage

You can use the `ActionRateLimiter` facade to control how many times an action can be executed within a specified time period.

### Using try/catch

```php
use Abolaradev\ActionRateLimiter\Facades\ActionRateLimiter;
use Symfony\Component\HttpKernel\Exception\TooManyRequestsHttpException;

public function store()
{
    try {
        ActionRateLimiter::maxAttempts(5)
            ->decaySeconds(60)
            ->attempt(function () {
                // Your action logic...
            });

    } catch (TooManyRequestsHttpException $e) {
        $message = $e->getMessage();
        $availableIn = ActionRateLimiter::availableIn();

        // Handle rate limit exceeded...
    }
}
```

In this example, the action can be executed up to 5 times within 60 seconds. Further attempts will throw a `TooManyRequestsHttpException`.


### Using Scopes

You can use `scope()` to isolate rate limits between different actions. Each scope maintains its own rate-limit bucket, allowing you to apply different limits to different operations without affecting one another.

For example, consider two separate methods that perform increment and decrement operations:

```php
use Abolaradev\ActionRateLimiter\Facades\ActionRateLimiter;
use Symfony\Component\HttpKernel\Exception\TooManyRequestsHttpException;

public function increment()
{
    try {
        ActionRateLimiter::maxAttempts(5)
            ->decaySeconds(60)
            ->scope('increment')
            ->attempt(function () {
                // Increment logic
            });
    } catch (TooManyRequestsHttpException $e) {
        $availableIn = ActionRateLimiter::availableIn('increment');
    }
}

public function decrement()
{
    try {
        ActionRateLimiter::maxAttempts(3)
            ->decaySeconds(60)
            ->scope('decrement')
            ->attempt(function () {
                // Decrement logic
            });
    } catch (TooManyRequestsHttpException $e) {
        $availableIn = ActionRateLimiter::availableIn('decrement');
    }
}
```

In this example, the `increment` action is limited to 5 attempts per minute, while the `decrement` action is limited to 3 attempts per minute.

Since each action uses a different scope, their rate limits are tracked independently. Exceeding the limit for one action does not affect the other.

You can also use `availableIn('scope-name')`, `attempts('scope-name')`, and `remaining('scope-name')` to inspect the rate-limit status of a specific scope.

## Available Methods

The following methods are available on the `ActionRateLimiter` instance:

| Method | Description |
|---|---|
| `maxAttempts(int $maxAttempts)` | Sets the maximum number of allowed attempts. |
| `decaySeconds(int $decaySeconds)` | Sets the rate limit decay duration in seconds. |
| `key(string $key)` | Sets a custom key to identify the rate limit bucket. |
| `attempt(Closure $callable)` | Executes the callback if the rate limit has not been exceeded. Throws a `TooManyRequestsHttpException` otherwise. |
| `availableIn()` | Returns the number of seconds until the rate limit resets. |
| `remaining()` | Returns the number of remaining allowed attempts. |
| `attempts()` | Returns the number of attempts made for the current key. |
| `scope()` | Set the scope used to isolate rate limits between different actions.|





If you find this package useful, please don't forget to give it a ⭐ on GitHub. ❤️

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Contributing

Please see [CONTRIBUTING](CONTRIBUTING.md) for details.

## Security Vulnerabilities

Please review [our security policy](../../security/policy) for information on how to report security vulnerabilities.

## Credits

* [abolaradev](https://github.com/abolaradev)

* [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
