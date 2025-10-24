<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\RequestHandlerInterface as RequestHandler;
use Psr\SimpleCache\CacheInterface;
use App\Http\Core\Response as CoreResponse;

class ThrottleRequests
{
    /**
     * The cache store implementation.
     *
     * @var CacheInterface
     */
    protected $cache;

    /**
     * The maximum number of attempts allowed.
     *
     * @var int
     */
    protected $maxAttempts = 60;

    /**
     * The number of minutes to throttle for.
     *
     * @var int
     */
    protected $decayMinutes = 1;

    /**
     * The response generator callback.
     *
     * @var callable
     */
    protected $responseCallback;

    /**
     * Create a new request throttler.
     *
     * @param CacheInterface $cache
     * @return void
     */
    public function __construct(CacheInterface $cache)
    {
        $this->cache = $cache;
        $this->responseCallback = [$this, 'buildResponse'];
    }

    /**
     * Handle an incoming request.
     *
     * @param  Request  $request
     * @param  RequestHandler  $handler
     * @param  int  $maxAttempts
     * @param  int  $decayMinutes
     * @return Response
     */
    public function __invoke(
        Request $request, 
        RequestHandler $handler,
        int $maxAttempts = 60,
        int $decayMinutes = 1
    ): Response {
        $this->maxAttempts = $maxAttempts;
        $this->decayMinutes = $decayMinutes;
        
        $key = $this->resolveRequestSignature($request);
        
        if ($this->tooManyAttempts($key)) {
            return $this->buildException($key);
        }
        
        $this->incrementAttempts($key);
        
        $response = $handler->handle($request);
        
        return $this->addHeaders(
            $response,
            $this->maxAttempts,
            $this->calculateRemainingAttempts($key)
        );
    }

    /**
     * Resolve the number of attempts if the user is authenticated.
     *
     * @param  string  $key
     * @return int
     */
    protected function getAttempts(string $key): int
    {
        return $this->cache->get($key . ':attempts', 0);
    }

    /**
     * Increment the counter for a given key for a given decay time.
     *
     * @param  string  $key
     * @return void
     */
    protected function incrementAttempts(string $key): void
    {
        $attempts = $this->getAttempts($key) + 1;
        
        $this->cache->set(
            $key . ':attempts', 
            $attempts, 
            $this->decayMinutes * 60
        );
    }

    /**
     * Determine if the given key has been "accessed" too many times.
     *
     * @param  string  $key
     * @return bool
     */
    protected function tooManyAttempts(string $key): bool
    {
        return $this->getAttempts($key) > $this->maxAttempts;
    }

    /**
     * Calculate the number of remaining attempts.
     *
     * @param  string  $key
     * @return int
     */
    protected function calculateRemainingAttempts(string $key): int
    {
        $attempts = $this->getAttempts($key);
        return $this->maxAttempts - $attempts + 1;
    }

    /**
     * Resolve the number of retries left for the key.
     *
     * @param  string  $key
     * @return int
     */
    protected function retriesLeft(string $key): int
    {
        $attempts = $this->getAttempts($key);
        return max(0, $this->maxAttempts - $attempts);
    }

    /**
     * Resolve request signature.
     *
     * @param  Request  $request
     * @return string
     */
    protected function resolveRequestSignature(Request $request): string
    {
        // Use IP address and user agent to create a unique identifier
        $ip = $request->getServerParams()['REMOTE_ADDR'] ?? '0.0.0.0';
        $userAgent = $request->getHeaderLine('User-Agent');
        $path = $request->getUri()->getPath();
        
        return sha1($ip . '|' . $userAgent . '|' . $path);
    }

    /**
     * Create a 'too many attempts' response.
     *
     * @param  string  $key
     * @return Response
     */
    protected function buildException(string $key): Response
    {
        $retryAfter = $this->getTimeUntilNextRetry($key);
        
        $response = new SlimResponse();
        $response->getBody()->write(json_encode([
            'error' => 'Too Many Attempts',
            'message' => 'Too many attempts. Please try again later.'
        ]));
        
        return $this->addHeaders(
            $response->withStatus(429),
            $this->maxAttempts,
            $this->calculateRemainingAttempts($key),
            $retryAfter
        );
    }

    /**
     * Add the limit header information to the given response.
     *
     * @param  Response  $response
     * @param  int  $maxAttempts
     * @param  int  $remainingAttempts
     * @param  int|null  $retryAfter
     * @return Response
     */
    protected function addHeaders(
        Response $response, 
        int $maxAttempts, 
        int $remainingAttempts, 
        ?int $retryAfter = null
    ): Response {
        $headers = [
            'X-RateLimit-Limit' => $maxAttempts,
            'X-RateLimit-Remaining' => $remainingAttempts,
        ];
        
        if (!is_null($retryAfter)) {
            $headers['Retry-After'] = $retryAfter;
            $headers['X-RateLimit-Reset'] = time() + $retryAfter;
        }
        
        foreach ($headers as $key => $value) {
            $response = $response->withHeader($key, (string) $value);
        }
        
        return $response;
    }

    /**
     * Get the number of seconds until the next retry.
     *
     * @param  string  $key
     * @return int
     */
    protected function getTimeUntilNextRetry(string $key): int
    {
        $lastAttempt = $this->cache->get($key . ':attempts_timestamp', 0);
        
        if (!$lastAttempt) {
            return $this->decayMinutes * 60;
        }
        
        $nextAttempt = $lastAttempt + ($this->decayMinutes * 60);
        return max(0, $nextAttempt - time());
    }

    /**
     * Set the response callback.
     *
     * @param  callable  $callback
     * @return $this
     */
    public function setResponseCallback(callable $callback): self
    {
        $this->responseCallback = $callback;
        return $this;
    }

    /**
     * Build a "too many attempts" response.
     *
     * @param  string  $key
     * @return never
     */
    protected function buildResponse(string $key): never
    {
        $retryAfter = $this->getTimeUntilNextRetry($key);
        
        CoreResponse::json([
            'success' => false,
            'error' => 'Too Many Requests',
            'message' => 'Too many attempts. Please try again in ' . $retryAfter . ' seconds.'
        ], 429);
        
        exit; // Aseguramos que el script termine después de enviar la respuesta
    }
}