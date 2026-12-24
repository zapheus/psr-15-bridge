<?php

namespace Zapheus\Bridge\Psr\Zapheus;

use Psr\Http\Server\RequestHandlerInterface;
use Zapheus\Bridge\Psr\Interop\ServerRequest as PsrServerRequest;
use Zapheus\Contract\Http\Message\Request;
use Zapheus\Contract\Http\Server\Handler as Contract;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class Handler implements Contract
{
    /**
     * @var \Psr\Http\Server\RequestHandlerInterface
     */
    protected $self;

    /**
     * Initializes the handler instance.
     *
     * @param \Psr\Http\Server\RequestHandlerInterface $psr
     */
    public function __construct(RequestHandlerInterface $psr)
    {
        $this->self = $psr;
    }

    /**
     * Handles the request and returns a response.
     *
     * @param \Zapheus\Contract\Http\Message\Request $request
     *
     * @return \Zapheus\Contract\Http\Message\Response
     */
    public function handle(Request $request)
    {
        $psr = new PsrServerRequest($request);

        /** @phpstan-ignore-next-line */
        return new Response($this->self->handle($psr));
    }
}
