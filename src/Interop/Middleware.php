<?php

namespace Zapheus\Bridge\Psr\Interop;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Zapheus\Bridge\Psr\Zapheus\Handler;
use Zapheus\Bridge\Psr\Zapheus\Request;
use Zapheus\Contract\Http\Server\Middleware as Contract;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class Middleware implements MiddlewareInterface
{
    /**
     * @var \Zapheus\Contract\Http\Server\Middleware
     */
    protected $self;

    /**
     * Initializes the middleware instance.
     *
     * @param \Zapheus\Contract\Http\Server\Middleware $zapheus
     */
    public function __construct(Contract $zapheus)
    {
        $this->self = $zapheus;
    }

    /**
     * Processes an incoming server request.
     *
     * @param \Psr\Http\Message\ServerRequestInterface $request
     * @param \Psr\Http\Server\RequestHandlerInterface $handler
     *
     * @return \Psr\Http\Message\ResponseInterface
     */
    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        /** @phpstan-ignore-next-line */
        $zapheus = new Request($request);

        $next = new Handler($handler);

        return new Response($this->self->process($zapheus, $next));
    }
}
