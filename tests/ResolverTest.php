<?php

namespace Zapheus\Bridge\Psr;

use Zapheus\Bridge\Psr\Fixture\PsrMiddleware;
use Zapheus\Bridge\Psr\Fixture\SampleMiddleware;
use Zapheus\Bridge\Psr\Interop\Middleware;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class ResolverTest extends Testcase
{
    /**
     * @var \Zapheus\Bridge\Psr\Resolver
     */
    protected $self;

    /**
     * @return void
     */
    public function test_passed_if_psr_middleware_is_returned()
    {
        $middleware = new PsrMiddleware;

        $expect = $middleware;

        $actual = $this->self->resolve($middleware);

        $this->assertSame($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_zapheus_middleware_is_wrapped()
    {
        $expect = Middleware::class;

        $actual = $this->self->resolve(new SampleMiddleware);

        $this->assertInstanceOf($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_string_is_wrapped()
    {
        $expect = Wrapper::class;

        $actual = $this->self->resolve(PsrMiddleware::class);

        $this->assertInstanceOf($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_callable_is_wrapped()
    {
        $expect = Callback::class;

        $actual = $this->self->resolve(function ()
        {
            return null;
        });

        $this->assertInstanceOf($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_other_instance_is_wrapped()
    {
        $expect = Wrapper::class;

        $actual = $this->self->resolve(new \stdClass);

        $this->assertInstanceOf($expect, $actual);
    }

    /**
     * @return void
     */
    protected function doSetUp()
    {
        $this->self = new Resolver;
    }
}
