<?php

namespace Zapheus\Bridge\Psr;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class Wrapper implements MiddlewareInterface
{
    /**
     * @var mixed
     */
    protected $middleware;

    /**
     * @param mixed $middleware
     */
    public function __construct($middleware)
    {
        $this->middleware = $middleware;
    }

    /**
     * Processes an incoming server request and returns a response.
     *
     * @param \Psr\Http\Message\ServerRequestInterface $request
     * @param \Psr\Http\Server\RequestHandlerInterface $handler
     *
     * @return \Psr\Http\Message\ResponseInterface
     */
    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $middleware = $this->middleware;

        if (is_string($middleware))
        {
            $middleware = new $middleware;
        }

        /** @phpstan-ignore-next-line */
        return $middleware->process($request, $handler);
    }
}
