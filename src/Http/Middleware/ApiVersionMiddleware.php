<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\RequestHandlerInterface as RequestHandler;
use Psr\Http\Server\MiddlewareInterface;
use App\Http\Core\Response as CoreResponse;

class ApiVersionMiddleware implements MiddlewareInterface
{
    /**
     * The name of the header to check for API version.
     *
     * @var string
     */
    protected $headerName = 'Accept';

    /**
     * The regex pattern to extract version from the header.
     *
     * @var string
     */
    protected $headerPattern = '/^application\/vnd\.api\.v(\d+)\+(json|xml)$/';

    /**
     * The name of the query parameter to check for API version.
     *
     * @var string
     */
    protected $queryParam = 'api_version';

    /**
     * The default API version to use if none is specified.
     *
     * @var string
     */
    protected $defaultVersion = '1';

    /**
     * Whether to use URL-based versioning (e.g., /v1/resource).
     *
     * @var bool
     */
    protected $useUrlVersioning = true;

    /**
     * The URI prefix for API routes (e.g., 'api').
     *
     * @var string
     */
    protected $apiPrefix = 'api';

    /**
     * Handle the API versioning for the request.
     *
     * @param  Request  $request
     * @param  RequestHandler $handler
     * @return Response
     */
    public function process(Request $request, RequestHandler $handler): Response
    {
        $version = $this->getVersionFromRequest($request);
        
        // Store the version as a request attribute for later use
        $request = $request->withAttribute('api_version', $version);
        
        // If using URL versioning, modify the request URI
        if ($this->useUrlVersioning) {
            $request = $this->processUrlVersioning($request, $version);
        }
        
        // Handle the request and get the response
        $response = $handler->handle($request);
        
        // Add version information to the response headers
        return $this->addVersionHeaders($response, $version);
    }

    /**
     * Determine the API version from the request.
     *
     * @param  Request  $request
     * @return string
     */
    protected function getVersionFromRequest(Request $request): string
    {
        // 1. Check for version in the Accept header
        if ($version = $this->getVersionFromHeader($request)) {
            return $version;
        }
        
        // 2. Check for version in query parameter
        $queryParams = $request->getQueryParams();
        if (isset($queryParams[$this->queryParam])) {
            return (string) $queryParams[$this->queryParam];
        }
        
        // 3. Check for version in URL if URL versioning is enabled
        if ($this->useUrlVersioning) {
            $path = $request->getUri()->getPath();
            if (preg_match('#^/?' . preg_quote($this->apiPrefix, '#') . '/v(\d+)/#', $path, $matches)) {
                return $matches[1];
            }
        }
        
        // 4. Return the default version
        return $this->defaultVersion;
    }

    /**
     * Extract the API version from the Accept header.
     *
     * @param  Request  $request
     * @return string|null
     */
    protected function getVersionFromHeader(Request $request): ?string
    {
        $acceptHeader = $request->getHeaderLine($this->headerName);
        
        if (preg_match($this->headerPattern, $acceptHeader, $matches)) {
            return $matches[1]; // Return the version number
        }
        
        return null;
    }

    /**
     * Process URL-based versioning by modifying the request URI.
     *
     * @param  Request  $request
     * @param  string  $version
     * @return Request
     */
    protected function processUrlVersioning(Request $request, string $version): Request
    {
        $uri = $request->getUri();
        $path = $uri->getPath();
        
        // Check if the path already has a version
        $pattern = '#^/?' . preg_quote($this->apiPrefix, '#') . '(?:/v\d+)?/#';
        
        if (preg_match($pattern, $path)) {
            // Replace existing version with the detected one
            $newPath = preg_replace(
                '#^/?' . preg_quote($this->apiPrefix, '#') . '(?:/v\d+)?(/.+)$#',
                '/' . $this->apiPrefix . '/v' . $version . '$1',
                $path
            );
        } else {
            // Add version to the path
            $newPath = '/' . $this->apiPrefix . '/v' . $version . $path;
        }
        
        // Update the URI with the new path
        $uri = $uri->withPath($newPath);
        
        return $request->withUri($uri);
    }

    /**
     * Add version information to the response headers.
     *
     * @param  Response  $response
     * @param  string  $version
     * @return Response
     */
    protected function addVersionHeaders(Response $response, string $version): Response
    {
        // Obtener el cuerpo de la respuesta existente si lo hay
        $body = $response->getBody();
        $data = json_decode((string)$body, true) ?: [];
        
        // Asegurarse de que los datos sean un array
        if (!is_array($data)) {
            $data = ['data' => $data];
        }
        
        // Agregar metadatos de versión
        $data['meta'] = array_merge(
            $data['meta'] ?? [],
            [
                'version' => $version,
                'supported_versions' => ['1', '2', '3']
            ]
        );
        
        // Devolver una nueva respuesta con los encabezados y el cuerpo actualizado
        CoreResponse::json($data, $response->getStatusCode(), [
            'X-API-Version' => $version,
            'X-API-Version-Supported' => '1,2,3'
        ]);
        
        // Como CoreResponse::json() ya envía la respuesta, necesitamos terminar la ejecución
        exit;
    }

    /**
     * Set the header name for version detection.
     *
     * @param  string  $headerName
     * @return self
     */
    public function setHeaderName(string $headerName): self
    {
        $this->headerName = $headerName;
        return $this;
    }

    /**
     * Set the header pattern for version extraction.
     *
     * @param  string  $headerPattern
     * @return self
     */
    public function setHeaderPattern(string $headerPattern): self
    {
        $this->headerPattern = $headerPattern;
        return $this;
    }

    /**
     * Set the query parameter name for version detection.
     *
     * @param  string  $queryParam
     * @return self
     */
    public function setQueryParam(string $queryParam): self
    {
        $this->queryParam = $queryParam;
        return $this;
    }

    /**
     * Set the default API version.
     *
     * @param  string  $defaultVersion
     * @return self
     */
    public function setDefaultVersion(string $defaultVersion): self
    {
        $this->defaultVersion = $defaultVersion;
        return $this;
    }

    /**
     * Enable or disable URL-based versioning.
     *
     * @param  bool  $enabled
     * @return self
     */
    public function useUrlVersioning(bool $enabled = true): self
    {
        $this->useUrlVersioning = $enabled;
        return $this;
    }

    /**
     * Set the API prefix for URL-based versioning.
     *
     * @param  string  $prefix
     * @return self
     */
    public function setApiPrefix(string $prefix): self
    {
        $this->apiPrefix = trim($prefix, '/');
        return $this;
    }
}