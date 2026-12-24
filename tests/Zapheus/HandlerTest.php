<?php

namespace Zapheus\Bridge\Psr\Zapheus;

use Zapheus\Bridge\Psr\Fixture\PsrHandler;
use Zapheus\Bridge\Psr\Testcase;
use Zapheus\Http\Message\Request as ZapheusRequest;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class HandlerTest extends Testcase
{
    /**
     * @var \Zapheus\Bridge\Psr\Zapheus\Handler
     */
    protected $self;

    /**
     * @return void
     */
    public function test_passed_if_body_is_returned()
    {
        $request = new ZapheusRequest('GET', '/', array('REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/', 'SERVER_NAME' => 'localhost', 'SERVER_PORT' => '80'));

        $response = $this->self->handle($request);

        $expect = 'Hello world';

        $actual = (string) $response->getBody();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    public function test_passed_if_status_code_is_returned()
    {
        $request = new ZapheusRequest('GET', '/', array('REQUEST_METHOD' => 'GET', 'REQUEST_URI' => '/', 'SERVER_NAME' => 'localhost', 'SERVER_PORT' => '80'));

        $response = $this->self->handle($request);

        $expect = 200;

        $actual = $response->getStatusCode();

        $this->assertEquals($expect, $actual);
    }

    /**
     * @return void
     */
    protected function doSetUp()
    {
        $this->self = new Handler(new PsrHandler);
    }
}
