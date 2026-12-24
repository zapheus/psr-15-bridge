# PSR-15 Bridge

[![Latest Version on Packagist][ico-version]][link-packagist]
[![Software License][ico-license]][link-license]
[![Build Status][ico-build]][link-build]
[![Coverage Status][ico-coverage]][link-coverage]
[![Total Downloads][ico-downloads]][link-downloads]

Converts [PSR-15](https://www.php-fig.org/psr/psr-15) (HTTP Server Request Handlers) packages to [Zapheus](https://roug.in/zapheus/) middleware and request handlers and vice versa with its own PSR-15 implementation.

## Installation

Install `PSR-15 Bridge` via [Composer](https://getcomposer.org/):

``` bash
$ composer require zapheus/psr-15-bridge
```

## Basic usage

The bridge converts middleware in both directions and also ships its own
[PSR-15](https://www.php-fig.org/psr/psr-15) implementation.

### PSR to Zapheus

Wrap a PSR-15 middleware into a Zapheus middleware, then push it into the
framework's dispatcher:

``` php
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Zapheus\Bridge\Psr\Response;
use Zapheus\Bridge\Psr\Zapheus\Middleware;
use Zapheus\Http\Message\Request;
use Zapheus\Http\Server\Dispatcher;

class PsrMiddleware implements MiddlewareInterface
{
    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        $response = new Response(200);

        $response->getBody()->write('Hello world');

        return $response;
    }
}

// Wrap it into a Zapheus middleware -----------
$middleware = new Middleware(new PsrMiddleware);
// ---------------------------------------------

// Push it into the framework dispatcher ---
$dispatcher = new Dispatcher;

$dispatcher->push($middleware);
// -----------------------------------------

$data = array('SERVER_PORT' => 80);
$data['REQUEST_METHOD'] = 'GET';
$data['REQUEST_URI'] = '/';
$data['SERVER_NAME'] = 'localhost';

$request = new Request('GET', '/', $data);

// Returns a Zapheus response with "Hello world" ---
echo $dispatcher->dispatch($request)->getBody();
// -------------------------------------------------
```

A PSR-15 request handler is wrapped the same way with
`Zapheus\Bridge\Psr\Zapheus\Handler`.

### Zapheus to PSR

Wrap a Zapheus request handler into a PSR-15 request handler:

``` php
use Zapheus\Bridge\Psr\Interop\RequestHandler;
use Zapheus\Bridge\Psr\ServerRequest;
use Zapheus\Contract\Http\Message\Request;
use Zapheus\Contract\Http\Server\Handler;
use Zapheus\Http\Message\Response;

class ZapheusHandler implements Handler
{
    public function handle(Request $request)
    {
        $response = new Response(200);

        $response->getBody()->write('Hello world');

        return $response;
    }
}

// Wrap it into a PSR-15 request handler ---------
$handler = new RequestHandler(new ZapheusHandler);
// -----------------------------------------------

$data = array('SERVER_PORT' => 80);
$data['REQUEST_METHOD'] = 'GET';
$data['REQUEST_URI'] = '/';
$data['SERVER_NAME'] = 'localhost';

$request = new ServerRequest($data);

// Returns a PSR-7 response with "Hello world" ---
echo $handler->handle($request)->getBody();
// -----------------------------------------------
```

A Zapheus middleware is wrapped the same way with `Zapheus\Bridge\Psr\Interop\Middleware`.

### Standalone PSR implementation

The bridge's own PSR-15 middleware queue can also be used directly:

``` php
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;
use Zapheus\Bridge\Psr\Dispatcher;
use Zapheus\Bridge\Psr\Response;
use Zapheus\Bridge\Psr\ServerRequest;

class HomeHandler implements RequestHandlerInterface
{
    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $response = new Response(200);

        $response->getBody()->write('Hello world');

        return $response;
    }
}

// Adds a callable middleware --------
$dispatcher = new Dispatcher;

$fn = function (ServerRequestInterface $request, RequestHandlerInterface $handler)
{
    return $handler->handle($request);
};

$dispatcher->push($fn);
// -----------------------------------

// Returns "Hello world" using the "HomeHandler ---------
$data = array('SERVER_PORT' => 80);
$data['REQUEST_METHOD'] = 'GET';
$data['REQUEST_URI'] = '/';
$data['SERVER_NAME'] = 'localhost';

$request = new ServerRequest($data);

$handler = new HomeHandler;

echo $dispatcher->process($request, $handler)->getBody();
// ------------------------------------------------------
```

The `push` method accepts PSR-15 middleware, Zapheus middleware, callables, and
class-strings. Use `setStack` to replace the whole stack at once, and `getStack`
to retrieve the resolved middleware list.

## Changelog

Please see [CHANGELOG][link-changelog] for more recent changes and latest updates.

## Contributing

See [CONTRIBUTING][link-contributing] on how to contribute to the project.

## License

The MIT License (MIT). Please see [LICENSE][link-license] for more information.

[ico-build]: https://img.shields.io/github/actions/workflow/status/zapheus/psr-15-bridge/build.yml?style=flat-square
[ico-coverage]: https://img.shields.io/codecov/c/github/zapheus/psr-15-bridge?style=flat-square
[ico-downloads]: https://img.shields.io/packagist/dt/zapheus/psr-15-bridge.svg?style=flat-square
[ico-license]: https://img.shields.io/badge/license-MIT-brightgreen.svg?style=flat-square
[ico-version]: https://img.shields.io/packagist/v/zapheus/psr-15-bridge.svg?style=flat-square

[link-build]: https://github.com/zapheus/psr-15-bridge/actions
[link-changelog]: https://github.com/zapheus/psr-15-bridge/blob/master/CHANGELOG.md
[link-contributing]: https://github.com/zapheus/psr-15-bridge/blob/master/CONTRIBUTING.md
[link-coverage]: https://app.codecov.io/gh/zapheus/psr-15-bridge
[link-downloads]: https://packagist.org/packages/zapheus/psr-15-bridge
[link-license]: https://github.com/zapheus/psr-15-bridge/blob/master/LICENSE.md
[link-packagist]: https://packagist.org/packages/zapheus/psr-15-bridge
