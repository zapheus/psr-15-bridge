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
class Callback implements MiddlewareInterface
{
    /**
     * @var callable
     */
    protected $self;

    /**
     * @param callable $self
     */
    public function __construct($self)
    {
        $this->self = $self;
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
        $self = $this->self;

        /** @var \Psr\Http\Message\ResponseInterface */
        return $self($request, $handler);
    }
}
