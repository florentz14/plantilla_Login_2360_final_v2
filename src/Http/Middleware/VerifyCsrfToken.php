<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\RequestHandlerInterface as RequestHandler;
use App\Http\Core\Response as CoreResponse;

class VerifyCsrfToken
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array
     */
    protected $except = [
        // Add routes that should be excluded from CSRF protection here
        // Example: 'api/*', 'webhook/*'
    ];

    /**
     * Handle an incoming request.
     *
     * @param  Request  $request
     * @param  RequestHandler  $handler
     * @return Response
     */
    public function __invoke(Request $request, RequestHandler $handler): Response
    {
        if ($this->isReading($request) || $this->inExceptArray($request) || $this->tokensMatch($request)) {
            return $handler->handle($request);
        }

        return $this->addTokenToResponse(
            $this->createUnauthorizedResponse()
        );
    }

    /**
     * Determine if the request has a URI that should pass through CSRF verification.
     *
     * @param  Request  $request
     * @return bool
     */
    protected function inExceptArray(Request $request): bool
    {
        $uri = $request->getUri()->getPath();
        
        foreach ($this->except as $except) {
            if ($except !== '/') {
                $except = trim($except, '/');
            }
            
            if ($request->is($except)) {
                return true;
            }
        }
        
        return false;
    }

    /**
     * Determine if the session and input CSRF tokens match.
     *
     * @param  Request  $request
     * @return bool
     */
    protected function tokensMatch(Request $request): bool
    {
        $token = $this->getTokenFromRequest($request);
        
        if (!is_string($token)) {
            return false;
        }
        
        $session = $request->getAttribute('session');
        
        if (!$session || !$session->has('_token')) {
            return false;
        }
        
        return hash_equals($session->get('_token'), $token);
    }

    /**
     * Get the CSRF token from the request.
     *
     * @param  Request  $request
     * @return string|null
     */
    protected function getTokenFromRequest(Request $request): ?string
    {
        $token = $request->getHeaderLine('X-CSRF-TOKEN');
        
        if (empty($token)) {
            $params = $request->getParsedBody();
            $token = is_array($params) ? ($params['_token'] ?? null) : null;
        }
        
        return $token;
    }

    /**
     * Determine if the HTTP request uses a 'read' verb.
     *
     * @param  Request  $request
     * @return bool
     */
    protected function isReading(Request $request): bool
    {
        return in_array($request->getMethod(), ['HEAD', 'GET', 'OPTIONS']);
    }

    /**
     * Create a new response instance for unauthorized access.
     *
     * @return never
     */
    protected function createUnauthorizedResponse(): never
    {
        CoreResponse::json([
            'success' => false,
            'error' => 'CSRF token mismatch',
            'message' => 'The CSRF token is invalid or has expired. Please refresh the page and try again.'
        ], 419);
        
        exit; // Aseguramos que el script termine después de enviar la respuesta
    }

    /**
     * Add CSRF token to the response.
     *
     * @param  Response  $response
     * @return never
     */
    protected function addTokenToResponse(Response $response): never
    {
        $token = bin2hex(random_bytes(32));
        
        // If using a session, you might want to store the token in the session
        // $request->getAttribute('session')->set('_token', $token);
        
        CoreResponse::json([
            'success' => false,
            'error' => 'CSRF token required',
            'message' => 'A CSRF token is required for this request.'
        ], 403, ['X-CSRF-TOKEN' => $token]);
        
        exit; // Aseguramos que el script termine después de enviar la respuesta
    }
}