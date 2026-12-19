<?php

declare(strict_types=1);

namespace PsrDiscovery\Internal\Providers;

use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\ResponseFactoryInterface;
use Psr\Http\Message\ServerRequestFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Psr\Http\Message\UploadedFileFactoryInterface;
use Psr\Http\Message\UriFactoryInterface;
use PsrDiscovery\Internal\Builds;
use PsrDiscovery\Internal\Hint;

#[Hint(ServerRequestFactoryInterface::class, package: 'neos/http-factories', constraint: '^7.0 || ^8.0 || ^9.0')]
final class Psr17
{
    #[Builds(RequestFactoryInterface::class, package: 'psr-mock/http-factory-implementation', constraint: '^1.0', testing: true)]
    public static function psrMockRequestFactory(): RequestFactoryInterface
    {
        return new \PsrMock\Psr17\RequestFactory();
    }

    #[Builds(ResponseFactoryInterface::class, package: 'psr-mock/http-factory-implementation', constraint: '^1.0', testing: true)]
    public static function psrMockResponseFactory(): ResponseFactoryInterface
    {
        return new \PsrMock\Psr17\ResponseFactory();
    }

    #[Builds(StreamFactoryInterface::class, package: 'psr-mock/http-factory-implementation', constraint: '^1.0', testing: true)]
    public static function psrMockStreamFactory(): StreamFactoryInterface
    {
        return new \PsrMock\Psr17\StreamFactory();
    }

    #[Builds([RequestFactoryInterface::class, ResponseFactoryInterface::class, ServerRequestFactoryInterface::class, StreamFactoryInterface::class, UploadedFileFactoryInterface::class, UriFactoryInterface::class], package: 'guzzlehttp/psr7', constraint: '^2.0 || ^3.0')]
    public static function guzzle(): RequestFactoryInterface&ResponseFactoryInterface&ServerRequestFactoryInterface&StreamFactoryInterface&UploadedFileFactoryInterface&UriFactoryInterface
    {
        return new \GuzzleHttp\Psr7\HttpFactory();
    }

    #[Builds([RequestFactoryInterface::class, ResponseFactoryInterface::class, ServerRequestFactoryInterface::class, StreamFactoryInterface::class, UploadedFileFactoryInterface::class, UriFactoryInterface::class], package: 'nyholm/psr7', constraint: '^1.0', with: ['symfony/framework-bundle', 'symfony/http-client', 'symfony/psr-http-message-bridge'])]
    public static function nyholm(): RequestFactoryInterface&ResponseFactoryInterface&ServerRequestFactoryInterface&StreamFactoryInterface&UploadedFileFactoryInterface&UriFactoryInterface
    {
        return new \Nyholm\Psr7\Factory\Psr17Factory();
    }

    #[Builds(RequestFactoryInterface::class, package: 'http-interop/http-factory-guzzle', constraint: '^1.0')]
    public static function httpInteropRequestFactory(): RequestFactoryInterface
    {
        return new \Http\Factory\Guzzle\RequestFactory();
    }

    #[Builds(ResponseFactoryInterface::class, package: 'http-interop/http-factory-guzzle', constraint: '^1.0')]
    public static function httpInteropResponseFactory(): ResponseFactoryInterface
    {
        return new \Http\Factory\Guzzle\ResponseFactory();
    }

    #[Builds(ServerRequestFactoryInterface::class, package: 'http-interop/http-factory-guzzle', constraint: '^1.0')]
    public static function httpInteropServerRequestFactory(): ServerRequestFactoryInterface
    {
        return new \Http\Factory\Guzzle\ServerRequestFactory();
    }

    #[Builds(StreamFactoryInterface::class, package: 'http-interop/http-factory-guzzle', constraint: '^1.0')]
    public static function httpInteropStreamFactory(): StreamFactoryInterface
    {
        return new \Http\Factory\Guzzle\StreamFactory();
    }

    #[Builds(UploadedFileFactoryInterface::class, package: 'http-interop/http-factory-guzzle', constraint: '^1.0')]
    public static function httpInteropUploadedFileFactory(): UploadedFileFactoryInterface
    {
        return new \Http\Factory\Guzzle\UploadedFileFactory();
    }

    #[Builds(UriFactoryInterface::class, package: 'http-interop/http-factory-guzzle', constraint: '^1.0')]
    public static function httpInteropUriFactory(): UriFactoryInterface
    {
        return new \Http\Factory\Guzzle\UriFactory();
    }

    #[Builds(RequestFactoryInterface::class, package: 'laminas/laminas-diactoros', constraint: '^3.0', with: ['mezzio/mezzio', 'laminas/laminas-stratigility'])]
    public static function laminasRequestFactory(): RequestFactoryInterface
    {
        return new \Laminas\Diactoros\RequestFactory();
    }

    #[Builds(ResponseFactoryInterface::class, package: 'laminas/laminas-diactoros', constraint: '^3.0', with: ['mezzio/mezzio', 'laminas/laminas-stratigility'])]
    public static function laminasResponseFactory(): ResponseFactoryInterface
    {
        return new \Laminas\Diactoros\ResponseFactory();
    }

    #[Builds(ServerRequestFactoryInterface::class, package: 'laminas/laminas-diactoros', constraint: '^3.0', with: ['mezzio/mezzio', 'laminas/laminas-stratigility'])]
    public static function laminasServerRequestFactory(): ServerRequestFactoryInterface
    {
        return new \Laminas\Diactoros\ServerRequestFactory();
    }

    #[Builds(StreamFactoryInterface::class, package: 'laminas/laminas-diactoros', constraint: '^3.0', with: ['mezzio/mezzio', 'laminas/laminas-stratigility'])]
    public static function laminasStreamFactory(): StreamFactoryInterface
    {
        return new \Laminas\Diactoros\StreamFactory();
    }

    #[Builds(UploadedFileFactoryInterface::class, package: 'laminas/laminas-diactoros', constraint: '^3.0', with: ['mezzio/mezzio', 'laminas/laminas-stratigility'])]
    public static function laminasUploadedFileFactory(): UploadedFileFactoryInterface
    {
        return new \Laminas\Diactoros\UploadedFileFactory();
    }

    #[Builds(UriFactoryInterface::class, package: 'laminas/laminas-diactoros', constraint: '^3.0', with: ['mezzio/mezzio', 'laminas/laminas-stratigility'])]
    public static function laminasUriFactory(): UriFactoryInterface
    {
        return new \Laminas\Diactoros\UriFactory();
    }

    #[Builds(RequestFactoryInterface::class, package: 'slim/psr7', constraint: '^1.0', with: ['slim/slim'])]
    public static function slimRequestFactory(): RequestFactoryInterface
    {
        return new \Slim\Psr7\Factory\RequestFactory();
    }

    #[Builds(ResponseFactoryInterface::class, package: 'slim/psr7', constraint: '^1.0', with: ['slim/slim'])]
    public static function slimResponseFactory(): ResponseFactoryInterface
    {
        return new \Slim\Psr7\Factory\ResponseFactory();
    }

    #[Builds(ServerRequestFactoryInterface::class, package: 'slim/psr7', constraint: '^1.0', with: ['slim/slim'])]
    public static function slimServerRequestFactory(): ServerRequestFactoryInterface
    {
        return new \Slim\Psr7\Factory\ServerRequestFactory();
    }

    #[Builds(StreamFactoryInterface::class, package: 'slim/psr7', constraint: '^1.0', with: ['slim/slim'])]
    public static function slimStreamFactory(): StreamFactoryInterface
    {
        return new \Slim\Psr7\Factory\StreamFactory();
    }

    #[Builds(UploadedFileFactoryInterface::class, package: 'slim/psr7', constraint: '^1.0', with: ['slim/slim'])]
    public static function slimUploadedFileFactory(): UploadedFileFactoryInterface
    {
        return new \Slim\Psr7\Factory\UploadedFileFactory();
    }

    #[Builds(UriFactoryInterface::class, package: 'slim/psr7', constraint: '^1.0', with: ['slim/slim'])]
    public static function slimUriFactory(): UriFactoryInterface
    {
        return new \Slim\Psr7\Factory\UriFactory();
    }

    #[Builds(ResponseFactoryInterface::class, package: 'typo3/cms-core', constraint: '^12.0 || ^13.0 || ^14.0')]
    public static function typo3ResponseFactory(): ResponseFactoryInterface
    {
        return new \TYPO3\CMS\Core\Http\ResponseFactory();
    }

    #[Builds(ServerRequestFactoryInterface::class, package: 'typo3/cms-core', constraint: '^12.0 || ^13.0 || ^14.0')]
    public static function typo3ServerRequestFactory(): ServerRequestFactoryInterface
    {
        return new \TYPO3\CMS\Core\Http\ServerRequestFactory();
    }

    #[Builds(StreamFactoryInterface::class, package: 'typo3/cms-core', constraint: '^12.0 || ^13.0 || ^14.0')]
    public static function typo3StreamFactory(): StreamFactoryInterface
    {
        return new \TYPO3\CMS\Core\Http\StreamFactory();
    }

    #[Builds(UploadedFileFactoryInterface::class, package: 'typo3/cms-core', constraint: '^12.0 || ^13.0 || ^14.0')]
    public static function typo3UploadedFileFactory(): UploadedFileFactoryInterface
    {
        return new \TYPO3\CMS\Core\Http\UploadedFileFactory();
    }

    #[Builds(UriFactoryInterface::class, package: 'typo3/cms-core', constraint: '^12.0 || ^13.0 || ^14.0')]
    public static function typo3UriFactory(): UriFactoryInterface
    {
        return new \TYPO3\CMS\Core\Http\UriFactory();
    }

    #[Builds(RequestFactoryInterface::class, package: 'nimbly/capsule', constraint: '^2.0 || ^3.0')]
    public static function nimblyRequestFactory(): RequestFactoryInterface
    {
        return new \Nimbly\Capsule\Factory\RequestFactory();
    }

    #[Builds(ResponseFactoryInterface::class, package: 'nimbly/capsule', constraint: '^2.0 || ^3.0')]
    public static function nimblyResponseFactory(): ResponseFactoryInterface
    {
        return new \Nimbly\Capsule\Factory\ResponseFactory();
    }

    #[Builds(ServerRequestFactoryInterface::class, package: 'nimbly/capsule', constraint: '^2.0 || ^3.0')]
    public static function nimblyServerRequestFactory(): ServerRequestFactoryInterface
    {
        return new \Nimbly\Capsule\Factory\ServerRequestFactory();
    }

    #[Builds(StreamFactoryInterface::class, package: 'nimbly/capsule', constraint: '^2.0 || ^3.0')]
    public static function nimblyStreamFactory(): StreamFactoryInterface
    {
        return new \Nimbly\Capsule\Factory\StreamFactory();
    }

    #[Builds(UploadedFileFactoryInterface::class, package: 'nimbly/capsule', constraint: '^2.0 || ^3.0')]
    public static function nimblyUploadedFileFactory(): UploadedFileFactoryInterface
    {
        return new \Nimbly\Capsule\Factory\UploadedFileFactory();
    }

    #[Builds(UriFactoryInterface::class, package: 'nimbly/capsule', constraint: '^2.0 || ^3.0')]
    public static function nimblyUriFactory(): UriFactoryInterface
    {
        return new \Nimbly\Capsule\Factory\UriFactory();
    }

    #[Builds(RequestFactoryInterface::class, package: 'tuupola/http-factory', constraint: '^1.0.2')]
    public static function tuupolaRequestFactory(): RequestFactoryInterface
    {
        return new \Tuupola\Http\Factory\RequestFactory();
    }

    #[Builds(ResponseFactoryInterface::class, package: 'tuupola/http-factory', constraint: '^1.0.2')]
    public static function tuupolaResponseFactory(): ResponseFactoryInterface
    {
        return new \Tuupola\Http\Factory\ResponseFactory();
    }

    #[Builds(ServerRequestFactoryInterface::class, package: 'tuupola/http-factory', constraint: '^1.0.2')]
    public static function tuupolaServerRequestFactory(): ServerRequestFactoryInterface
    {
        return new \Tuupola\Http\Factory\ServerRequestFactory();
    }

    #[Builds(StreamFactoryInterface::class, package: 'tuupola/http-factory', constraint: '^1.0.2')]
    public static function tuupolaStreamFactory(): StreamFactoryInterface
    {
        return new \Tuupola\Http\Factory\StreamFactory();
    }

    #[Builds(UploadedFileFactoryInterface::class, package: 'tuupola/http-factory', constraint: '^1.0.2')]
    public static function tuupolaUploadedFileFactory(): UploadedFileFactoryInterface
    {
        return new \Tuupola\Http\Factory\UploadedFileFactory();
    }

    #[Builds(UriFactoryInterface::class, package: 'tuupola/http-factory', constraint: '^1.0.2')]
    public static function tuupolaUriFactory(): UriFactoryInterface
    {
        return new \Tuupola\Http\Factory\UriFactory();
    }

    #[Builds(RequestFactoryInterface::class, package: 'httpsoft/http-message', constraint: '^1.0.4')]
    public static function httpSoftRequestFactory(): RequestFactoryInterface
    {
        return new \HttpSoft\Message\RequestFactory();
    }

    #[Builds(ResponseFactoryInterface::class, package: 'httpsoft/http-message', constraint: '^1.0.4')]
    public static function httpSoftResponseFactory(): ResponseFactoryInterface
    {
        return new \HttpSoft\Message\ResponseFactory();
    }

    #[Builds(ServerRequestFactoryInterface::class, package: 'httpsoft/http-message', constraint: '^1.0.4')]
    public static function httpSoftServerRequestFactory(): ServerRequestFactoryInterface
    {
        return new \HttpSoft\Message\ServerRequestFactory();
    }

    #[Builds(StreamFactoryInterface::class, package: 'httpsoft/http-message', constraint: '^1.0.4')]
    public static function httpSoftStreamFactory(): StreamFactoryInterface
    {
        return new \HttpSoft\Message\StreamFactory();
    }

    #[Builds(UploadedFileFactoryInterface::class, package: 'httpsoft/http-message', constraint: '^1.0.4')]
    public static function httpSoftUploadedFileFactory(): UploadedFileFactoryInterface
    {
        return new \HttpSoft\Message\UploadedFileFactory();
    }

    #[Builds(UriFactoryInterface::class, package: 'httpsoft/http-message', constraint: '^1.0.4')]
    public static function httpSoftUriFactory(): UriFactoryInterface
    {
        return new \HttpSoft\Message\UriFactory();
    }

    #[Builds(RequestFactoryInterface::class, package: 'art4/requests-psr18-adapter', constraint: '^1.0.1')]
    public static function art4RequestFactory(): RequestFactoryInterface
    {
        return new \Art4\Requests\Psr\HttpClient();
    }

    #[Builds(RequestFactoryInterface::class, package: 'neos/http-factories', constraint: '^7.0 || ^8.0 || ^9.0')]
    public static function neosRequestFactory(): RequestFactoryInterface
    {
        return new \Neos\Http\Factories\RequestFactory();
    }

    #[Builds(ResponseFactoryInterface::class, package: 'neos/http-factories', constraint: '^7.0 || ^8.0 || ^9.0')]
    public static function neosResponseFactory(): ResponseFactoryInterface
    {
        return new \Neos\Http\Factories\ResponseFactory();
    }

    #[Builds(StreamFactoryInterface::class, package: 'neos/http-factories', constraint: '^7.0 || ^8.0 || ^9.0')]
    public static function neosStreamFactory(): StreamFactoryInterface
    {
        return new \Neos\Http\Factories\StreamFactory();
    }

    #[Builds(UploadedFileFactoryInterface::class, package: 'neos/http-factories', constraint: '^7.0 || ^8.0 || ^9.0')]
    public static function neosUploadedFileFactory(): UploadedFileFactoryInterface
    {
        return new \Neos\Http\Factories\UploadedFileFactory();
    }

    #[Builds(UriFactoryInterface::class, package: 'neos/http-factories', constraint: '^7.0 || ^8.0 || ^9.0')]
    public static function neosUriFactory(): UriFactoryInterface
    {
        return new \Neos\Http\Factories\UriFactory();
    }

    #[Builds(UriFactoryInterface::class, package: 'league/uri', constraint: '^6.4 || ^7.0')]
    public static function leagueUri(): UriFactoryInterface
    {
        return new \League\Uri\HttpFactory();
    }

    #[Builds(UriFactoryInterface::class, package: 'phrity/net-uri', constraint: '^1.0 || ^2.0')]
    public static function phrity(): UriFactoryInterface
    {
        return new \Phrity\Net\UriFactory();
    }
}
