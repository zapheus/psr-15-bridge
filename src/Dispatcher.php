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
class Dispatcher implements MiddlewareInterface
{
    /**
     * @var \Zapheus\Bridge\Psr\Resolver
     */
    protected $resolver;

    /**
     * @var \Psr\Http\Server\MiddlewareInterface[]
     */
    protected $stack = array();

    /**
     * @param mixed[] $stack
     */
    public function __construct(array $stack = array())
    {
        $this->resolver = new Resolver;

        $this->setStack($stack);
    }

    /**
     * Returns the list of added middlewares.
     *
     * @return \Psr\Http\Server\MiddlewareInterface[]
     */
    public function getStack()
    {
        return $this->stack;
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
        $handler = new Handler($this->getStack(), $handler);

        return $handler->handle($request);
    }

    /**
     * Adds a new middleware to the end of the stack.
     *
     * @param mixed $middleware
     *
     * @return self
     */
    public function push($middleware)
    {
        if (is_array($middleware))
        {
            foreach ($middleware as $item)
            {
                $this->push($item);
            }

            return $this;
        }

        $this->stack[] = $this->resolver->resolve($middleware);

        return $this;
    }

    /**
     * Sets a new stack of middlewares.
     *
     * @param mixed[] $stack
     *
     * @return self
     */
    public function setStack(array $stack)
    {
        $this->stack = array();

        foreach ($stack as $item)
        {
            $this->push($item);
        }

        return $this;
    }
}
