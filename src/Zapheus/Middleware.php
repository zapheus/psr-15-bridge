<?php

namespace Zapheus\Bridge\Psr\Zapheus;

use Psr\Http\Server\MiddlewareInterface;
use Zapheus\Bridge\Psr\Interop\RequestHandler as NextHandler;
use Zapheus\Bridge\Psr\Interop\ServerRequest as PsrServerRequest;
use Zapheus\Contract\Http\Message\Request;
use Zapheus\Contract\Http\Server\Handler;
use Zapheus\Contract\Http\Server\Middleware as Contract;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class Middleware implements Contract
{
    /**
     * @var \Psr\Http\Server\MiddlewareInterface
     */
    protected $self;

    /**
     * Initializes the middleware instance.
     *
     * @param \Psr\Http\Server\MiddlewareInterface $psr
     */
    public function __construct(MiddlewareInterface $psr)
    {
        $this->self = $psr;
    }

    /**
     * Processes an incoming request and returns a response.
     *
     * @param \Zapheus\Contract\Http\Message\Request $request
     * @param \Zapheus\Contract\Http\Server\Handler  $handler
     *
     * @return \Zapheus\Contract\Http\Message\Response
     */
    public function process(Request $request, Handler $handler)
    {
        $psr = new PsrServerRequest($request);

        $next = new NextHandler($handler);

        /** @phpstan-ignore-next-line */
        return new Response($this->self->process($psr, $next));
    }
}
