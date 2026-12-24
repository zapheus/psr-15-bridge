<?php

namespace Zapheus\Bridge\Psr\Interop;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Zapheus\Bridge\Psr\Zapheus\Request;
use Zapheus\Contract\Http\Server\Handler as Contract;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class RequestHandler implements RequestHandlerInterface
{
    /**
     * @var \Zapheus\Contract\Http\Server\Handler
     */
    protected $handler;

    /**
     * Initializes the request handler instance.
     *
     * @param \Zapheus\Contract\Http\Server\Handler $handler
     */
    public function __construct(Contract $handler)
    {
        $this->handler = $handler;
    }

    /**
     * Handles a request and produces a response.
     *
     * @param \Psr\Http\Message\ServerRequestInterface $request
     *
     * @return \Psr\Http\Message\ResponseInterface
     */
    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        /** @phpstan-ignore-next-line */
        $zapheus = new Request($request);

        return new Response($this->handler->handle($zapheus));
    }
}
