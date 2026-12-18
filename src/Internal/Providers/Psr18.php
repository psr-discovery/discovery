<?php

declare(strict_types=1);

namespace PsrDiscovery\Internal\Providers;

use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\ResponseFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Psr\Http\Message\UriFactoryInterface;
use PsrDiscovery\Discovery;
use PsrDiscovery\Internal\Builds;
use PsrDiscovery\Internal\Hint;

#[Hint(ClientInterface::class, package: 'tempest/http-client', constraint: '^1.0 || ^2.0 || ^3.0')]
#[Hint(ClientInterface::class, package: 'tempest/framework', constraint: '^1.0 || ^2.0 || ^3.0')]
final class Psr18
{
    #[Builds(ClientInterface::class, package: 'psr-mock/http-client-implementation', constraint: '^1.0', testing: true)]
    public static function psrMock(): ClientInterface
    {
        return new \PsrMock\Psr18\Client();
    }

    #[Builds(ClientInterface::class, package: 'php-http/mock-client', constraint: '^1.5', testing: true)]
    public static function phpHttpMock(Discovery $discovery): ClientInterface
    {
        return new \Http\Mock\Client(responseFactory: $discovery->find(ResponseFactoryInterface::class));
    }

    #[Builds(ClientInterface::class, package: 'guzzlehttp/guzzle', constraint: '^7.0 || ^8.0')]
    public static function guzzle(): ClientInterface
    {
        return new \GuzzleHttp\Client();
    }

    #[Builds(ClientInterface::class, package: 'symfony/http-client', constraint: '~4.3.7 || ^4.4.36 || ~5.3.13 || ^5.4.2 || ^6.0.2 || ^7.0 || ^8.0')]
    public static function symfony(Discovery $discovery): ClientInterface
    {
        return new \Symfony\Component\HttpClient\Psr18Client(
            responseFactory: $discovery->find(ResponseFactoryInterface::class),
            streamFactory: $discovery->find(StreamFactoryInterface::class),
        );
    }

    #[Builds(ClientInterface::class, package: 'php-http/guzzle7-adapter', constraint: '^0.1 || ^1.0')]
    public static function guzzle7Adapter(): ClientInterface
    {
        return new \Http\Adapter\Guzzle7\Client();
    }

    #[Builds(ClientInterface::class, package: 'php-http/curl-client', constraint: '^2.1')]
    public static function curl(Discovery $discovery): ClientInterface
    {
        return new \Http\Client\Curl\Client(
            responseFactory: $discovery->find(ResponseFactoryInterface::class),
            streamFactory: $discovery->find(StreamFactoryInterface::class),
        );
    }

    #[Builds(ClientInterface::class, package: 'kriswallsmith/buzz', constraint: '^1.0')]
    public static function buzz(Discovery $discovery): ClientInterface
    {
        return new \Buzz\Client\FileGetContents(responseFactory: $discovery->get(ResponseFactoryInterface::class));
    }

    #[Builds(ClientInterface::class, package: 'php-http/socket-client', constraint: '^2.0')]
    public static function socket(): ClientInterface
    {
        return new \Http\Client\Socket\Client();
    }

    #[Builds(ClientInterface::class, package: 'voku/httpful', constraint: '^2.2 || ^3.0')]
    public static function httpful(): ClientInterface
    {
        return new \Httpful\Client();
    }

    #[Builds(ClientInterface::class, package: 'joomla/http', constraint: '^3.0 || ^4.0')]
    public static function joomla(): ClientInterface
    {
        return new \Joomla\Http\Http();
    }

    #[Builds(ClientInterface::class, package: 'nimbly/shuttle', constraint: '^1.0 || ^2.0')]
    public static function shuttle(Discovery $discovery): ClientInterface
    {
        return new \Nimbly\Shuttle\Shuttle(
            requestFactory: $discovery->get(RequestFactoryInterface::class),
            responseFactory: $discovery->get(ResponseFactoryInterface::class),
            streamFactory: $discovery->get(StreamFactoryInterface::class),
            uriFactory: $discovery->get(UriFactoryInterface::class),
        );
    }

    #[Builds(ClientInterface::class, package: 'art4/requests-psr18-adapter', constraint: '^1.0.1')]
    public static function art4(): ClientInterface
    {
        return new \Art4\Requests\Psr\HttpClient();
    }

    #[Builds(ClientInterface::class, package: 'cakephp/http', constraint: '^4.0 || ^5.0')]
    public static function cake(): ClientInterface
    {
        return new \Cake\Http\Client();
    }
}
