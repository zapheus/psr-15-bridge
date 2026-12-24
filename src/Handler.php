<?php

namespace Zapheus\Bridge\Psr;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class Handler implements RequestHandlerInterface
{
    /**
     * @var \Psr\Http\Server\RequestHandlerInterface
     */
    protected $default;

    /**
     * @var integer
     */
    protected $index = 0;

    /**
     * @var \Psr\Http\Server\MiddlewareInterface[]
     */
    protected $stack;

    /**
     * @param \Psr\Http\Server\MiddlewareInterface[]   $stack
     * @param \Psr\Http\Server\RequestHandlerInterface $default
     */
    public function __construct(array $stack, RequestHandlerInterface $default)
    {
        $this->default = $default;

        $this->stack = $stack;
    }

    /**
     * @param \Psr\Http\Message\ServerRequestInterface $request
     *
     * @return \Psr\Http\Message\ResponseInterface
     */
    public function __invoke(ServerRequestInterface $request): ResponseInterface
    {
        return $this->handle($request);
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
        if (! isset($this->stack[$this->index]))
        {
            return $this->default->handle($request);
        }

        $item = $this->stack[$this->index];

        $next = $this->next();

        return $item->process($request, $next);
    }

    /**
     * Returns the next specified middleware.
     *
     * @return \Zapheus\Bridge\Psr\Handler
     */
    protected function next()
    {
        $next = clone $this;

        $next->index++;

        return $next;
    }
}
