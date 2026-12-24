<?php

namespace Zapheus\Bridge\Psr\Interop;

use Zapheus\Bridge\Psr\Fixture\PsrHandler;
use Zapheus\Bridge\Psr\Fixture\SampleMiddleware;
use Zapheus\Bridge\Psr\ServerRequest as PsrServerRequest;
use Zapheus\Bridge\Psr\Testcase;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class MiddlewareTest extends Testcase
{
    /**
     * @var \Zapheus\Bridge\Psr\Interop\Middleware
     */
    protected $self;

    /**
     * @return void
     */
    public function test_passed_if_body_is_returned()
    {
        $request = new PsrServerRequest(array('REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/', 'SERVER_NAME' => 'localhost', 'SERVER_PORT' => '80'));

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
        $request = new PsrServerRequest(array('REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/', 'SERVER_NAME' => 'localhost', 'SERVER_PORT' => '80'));

        $response = $this->self->process($request, new PsrHandler);

        $expect = 200;

        $actual = $response->getStatusCode();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    protected function doSetUp()
    {
        $this->self = new Middleware(new SampleMiddleware);
    }
}
