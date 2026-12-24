<?php

namespace Zapheus\Bridge\Psr\Fixture;

use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Zapheus\Bridge\Psr\Response;

/**
 * @package Zapheus
 *
 * @author Rougin Gutib <rougingutib@gmail.com>
 */
class PsrHandler implements RequestHandlerInterface
{
    /**
     * Handles a request and produces a response.
     *
     * @param \Psr\Http\Message\ServerRequestInterface $request
     *
     * @return \Psr\Http\Message\ResponseInterface
     */
    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $response = new Response(200);

        $response->getBody()->write('Hello world');

        return $response;
    }
}
