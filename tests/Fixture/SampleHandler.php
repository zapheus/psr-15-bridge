<?php

namespace Zapheus\Bridge\Psr\Fixture;

use Zapheus\Contract\Http\Message\Request;
use Zapheus\Contract\Http\Server\Handler;
use Zapheus\Http\Message\Response;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class SampleHandler implements Handler
{
    /**
     * Handles the request and returns a response.
     *
     * @param \Zapheus\Contract\Http\Message\Request $request
     *
     * @return \Zapheus\Contract\Http\Message\Response
     */
    public function handle(Request $request)
    {
        $response = new Response(200);

        $response->getBody()->write('Hello world');

        return $response;
    }
}
