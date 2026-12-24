<?php

namespace Zapheus\Bridge\Psr;

use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Zapheus\Bridge\Psr\Fixture\PsrHandler;
use Zapheus\Bridge\Psr\Fixture\PsrMiddleware;
use Zapheus\Bridge\Psr\Fixture\SampleMiddleware;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class DispatcherTest extends Testcase
{
    /**
     * @var \Zapheus\Bridge\Psr\Dispatcher
     */
    protected $self;

    /**
     * @return void
     */
    public function test_passed_if_body_is_returned()
    {
        $request = new ServerRequest(array('REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/', 'SERVER_NAME' => 'localhost', 'SERVER_PORT' => '80'));

        $response = $this->self->process($request, new PsrHandler);

        $expect = 'Hello world';

        $actual = (string) $response->getBody();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_status_code_is_returned()
    {
        $request = new ServerRequest(array('REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/', 'SERVER_NAME' => 'localhost', 'SERVER_PORT' => '80'));

        $response = $this->self->process($request, new PsrHandler);

        $expect = 200;

        $actual = $response->getStatusCode();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_callable_is_resolved()
    {
        $request = new ServerRequest(array('REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/', 'SERVER_NAME' => 'localhost', 'SERVER_PORT' => '80'));

        $middleware = function (ServerRequestInterface $request, RequestHandlerInterface $handler)
        {
            return $handler->handle($request);
        };

        $dispatcher = new Dispatcher;

        $dispatcher->push($middleware);

        $response = $dispatcher->process($request, new PsrHandler);

        $expect = 'Hello world';

        $actual = (string) $response->getBody();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_array_of_middlewares_is_pushed()
    {
        $dispatcher = new Dispatcher;

        $dispatcher->push(array(new PsrMiddleware, new SampleMiddleware));

        $expect = 2;

        $actual = count($dispatcher->getStack());

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    protected function doSetUp()
    {
        $this->self = new Dispatcher(array(new PsrMiddleware, new SampleMiddleware));
    }
}
