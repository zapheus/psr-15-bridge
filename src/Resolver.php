<?php

namespace Zapheus\Bridge\Psr;

use Psr\Http\Server\MiddlewareInterface;
use Zapheus\Bridge\Psr\Interop\Middleware;
use Zapheus\Contract\Http\Server\Middleware as Contract;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class Resolver
{
    /**
     * Resolves the specified middleware into a PSR-15 middleware.
     *
     * @param mixed $middleware
     *
     * @return \Psr\Http\Server\MiddlewareInterface
     */
    public function resolve($middleware)
    {
        if ($middleware instanceof MiddlewareInterface)
        {
            return $middleware;
        }

        if ($middleware instanceof Contract)
        {
            return new Middleware($middleware);
        }

        if (is_string($middleware))
        {
            return new Wrapper($middleware);
        }

        if (is_callable($middleware))
        {
            return new Callback($middleware);
        }

        return new Wrapper($middleware);
    }
}
