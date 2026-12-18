<?php

declare(strict_types=1);

namespace PsrDiscovery\Internal;

final class Registry
{
    public const array BUILDS = [
        'Psr\\Http\\Message\\RequestFactoryInterface' => [
            [
                'package' => 'psr-mock/http-factory-implementation',
                'constraint' => '^1.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::psrMockRequestFactory',
                'testing' => true,
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'guzzlehttp/psr7',
                'constraint' => '^2.0 || ^3.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::guzzle',
                'testing' => false,
                'bounds' => [
                    ['2.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'nyholm/psr7',
                'constraint' => '^1.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::nyholm',
                'testing' => false,
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'http-interop/http-factory-guzzle',
                'constraint' => '^1.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::httpInteropRequestFactory',
                'testing' => false,
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'laminas/laminas-diactoros',
                'constraint' => '^2.0 || ^3.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::laminasRequestFactory',
                'testing' => false,
                'bounds' => [
                    ['2.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'slim/psr7',
                'constraint' => '^1.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::slimRequestFactory',
                'testing' => false,
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'typo3/cms-core',
                'constraint' => '^11.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::typo3RequestFactory',
                'testing' => false,
                'bounds' => [
                    ['11.0.0.0-dev', '>=', '12.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'nimbly/capsule',
                'constraint' => '^2.0 || ^3.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::nimblyRequestFactory',
                'testing' => false,
                'bounds' => [
                    ['2.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'tuupola/http-factory',
                'constraint' => '^1.0.2',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::tuupolaRequestFactory',
                'testing' => false,
                'bounds' => [
                    ['1.0.2.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'httpsoft/http-message',
                'constraint' => '^1.0.4',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::httpSoftRequestFactory',
                'testing' => false,
                'bounds' => [
                    ['1.0.4.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'art4/requests-psr18-adapter',
                'constraint' => '^1.0.1',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::art4RequestFactory',
                'testing' => false,
                'bounds' => [
                    ['1.0.1.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'neos/http-factories',
                'constraint' => '^7.0 || ^8.0 || ^9.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::neosRequestFactory',
                'testing' => false,
                'bounds' => [
                    ['7.0.0.0-dev', '>=', '10.0.0.0-dev', '<'],
                ],
            ],
        ],
        'Psr\\Http\\Message\\ResponseFactoryInterface' => [
            [
                'package' => 'psr-mock/http-factory-implementation',
                'constraint' => '^1.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::psrMockResponseFactory',
                'testing' => true,
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'guzzlehttp/psr7',
                'constraint' => '^2.0 || ^3.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::guzzle',
                'testing' => false,
                'bounds' => [
                    ['2.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'nyholm/psr7',
                'constraint' => '^1.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::nyholm',
                'testing' => false,
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'http-interop/http-factory-guzzle',
                'constraint' => '^1.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::httpInteropResponseFactory',
                'testing' => false,
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'laminas/laminas-diactoros',
                'constraint' => '^2.0 || ^3.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::laminasResponseFactory',
                'testing' => false,
                'bounds' => [
                    ['2.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'slim/psr7',
                'constraint' => '^1.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::slimResponseFactory',
                'testing' => false,
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'typo3/cms-core',
                'constraint' => '^11.0 || ^12.0 || ^13.0 || ^14.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::typo3ResponseFactory',
                'testing' => false,
                'bounds' => [
                    ['11.0.0.0-dev', '>=', '15.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'nimbly/capsule',
                'constraint' => '^2.0 || ^3.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::nimblyResponseFactory',
                'testing' => false,
                'bounds' => [
                    ['2.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'tuupola/http-factory',
                'constraint' => '^1.0.2',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::tuupolaResponseFactory',
                'testing' => false,
                'bounds' => [
                    ['1.0.2.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'httpsoft/http-message',
                'constraint' => '^1.0.4',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::httpSoftResponseFactory',
                'testing' => false,
                'bounds' => [
                    ['1.0.4.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'neos/http-factories',
                'constraint' => '^7.0 || ^8.0 || ^9.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::neosResponseFactory',
                'testing' => false,
                'bounds' => [
                    ['7.0.0.0-dev', '>=', '10.0.0.0-dev', '<'],
                ],
            ],
        ],
        'Psr\\Http\\Message\\StreamFactoryInterface' => [
            [
                'package' => 'psr-mock/http-factory-implementation',
                'constraint' => '^1.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::psrMockStreamFactory',
                'testing' => true,
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'guzzlehttp/psr7',
                'constraint' => '^2.0 || ^3.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::guzzle',
                'testing' => false,
                'bounds' => [
                    ['2.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'nyholm/psr7',
                'constraint' => '^1.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::nyholm',
                'testing' => false,
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'http-interop/http-factory-guzzle',
                'constraint' => '^1.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::httpInteropStreamFactory',
                'testing' => false,
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'laminas/laminas-diactoros',
                'constraint' => '^2.0 || ^3.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::laminasStreamFactory',
                'testing' => false,
                'bounds' => [
                    ['2.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'slim/psr7',
                'constraint' => '^1.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::slimStreamFactory',
                'testing' => false,
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'typo3/cms-core',
                'constraint' => '^11.0 || ^12.0 || ^13.0 || ^14.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::typo3StreamFactory',
                'testing' => false,
                'bounds' => [
                    ['11.0.0.0-dev', '>=', '15.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'nimbly/capsule',
                'constraint' => '^2.0 || ^3.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::nimblyStreamFactory',
                'testing' => false,
                'bounds' => [
                    ['2.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'tuupola/http-factory',
                'constraint' => '^1.0.2',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::tuupolaStreamFactory',
                'testing' => false,
                'bounds' => [
                    ['1.0.2.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'httpsoft/http-message',
                'constraint' => '^1.0.4',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::httpSoftStreamFactory',
                'testing' => false,
                'bounds' => [
                    ['1.0.4.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'neos/http-factories',
                'constraint' => '^7.0 || ^8.0 || ^9.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::neosStreamFactory',
                'testing' => false,
                'bounds' => [
                    ['7.0.0.0-dev', '>=', '10.0.0.0-dev', '<'],
                ],
            ],
        ],
        'Psr\\Http\\Message\\ServerRequestFactoryInterface' => [
            [
                'package' => 'guzzlehttp/psr7',
                'constraint' => '^2.0 || ^3.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::guzzle',
                'testing' => false,
                'bounds' => [
                    ['2.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'nyholm/psr7',
                'constraint' => '^1.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::nyholm',
                'testing' => false,
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'http-interop/http-factory-guzzle',
                'constraint' => '^1.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::httpInteropServerRequestFactory',
                'testing' => false,
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'laminas/laminas-diactoros',
                'constraint' => '^2.0 || ^3.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::laminasServerRequestFactory',
                'testing' => false,
                'bounds' => [
                    ['2.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'slim/psr7',
                'constraint' => '^1.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::slimServerRequestFactory',
                'testing' => false,
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'typo3/cms-core',
                'constraint' => '^11.0 || ^12.0 || ^13.0 || ^14.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::typo3ServerRequestFactory',
                'testing' => false,
                'bounds' => [
                    ['11.0.0.0-dev', '>=', '15.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'nimbly/capsule',
                'constraint' => '^2.0 || ^3.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::nimblyServerRequestFactory',
                'testing' => false,
                'bounds' => [
                    ['2.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'tuupola/http-factory',
                'constraint' => '^1.0.2',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::tuupolaServerRequestFactory',
                'testing' => false,
                'bounds' => [
                    ['1.0.2.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'httpsoft/http-message',
                'constraint' => '^1.0.4',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::httpSoftServerRequestFactory',
                'testing' => false,
                'bounds' => [
                    ['1.0.4.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
        ],
        'Psr\\Http\\Message\\UploadedFileFactoryInterface' => [
            [
                'package' => 'guzzlehttp/psr7',
                'constraint' => '^2.0 || ^3.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::guzzle',
                'testing' => false,
                'bounds' => [
                    ['2.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'nyholm/psr7',
                'constraint' => '^1.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::nyholm',
                'testing' => false,
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'http-interop/http-factory-guzzle',
                'constraint' => '^1.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::httpInteropUploadedFileFactory',
                'testing' => false,
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'laminas/laminas-diactoros',
                'constraint' => '^2.0 || ^3.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::laminasUploadedFileFactory',
                'testing' => false,
                'bounds' => [
                    ['2.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'slim/psr7',
                'constraint' => '^1.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::slimUploadedFileFactory',
                'testing' => false,
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'typo3/cms-core',
                'constraint' => '^11.0 || ^12.0 || ^13.0 || ^14.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::typo3UploadedFileFactory',
                'testing' => false,
                'bounds' => [
                    ['11.0.0.0-dev', '>=', '15.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'nimbly/capsule',
                'constraint' => '^2.0 || ^3.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::nimblyUploadedFileFactory',
                'testing' => false,
                'bounds' => [
                    ['2.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'tuupola/http-factory',
                'constraint' => '^1.0.2',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::tuupolaUploadedFileFactory',
                'testing' => false,
                'bounds' => [
                    ['1.0.2.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'httpsoft/http-message',
                'constraint' => '^1.0.4',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::httpSoftUploadedFileFactory',
                'testing' => false,
                'bounds' => [
                    ['1.0.4.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'neos/http-factories',
                'constraint' => '^7.0 || ^8.0 || ^9.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::neosUploadedFileFactory',
                'testing' => false,
                'bounds' => [
                    ['7.0.0.0-dev', '>=', '10.0.0.0-dev', '<'],
                ],
            ],
        ],
        'Psr\\Http\\Message\\UriFactoryInterface' => [
            [
                'package' => 'guzzlehttp/psr7',
                'constraint' => '^2.0 || ^3.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::guzzle',
                'testing' => false,
                'bounds' => [
                    ['2.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'nyholm/psr7',
                'constraint' => '^1.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::nyholm',
                'testing' => false,
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'http-interop/http-factory-guzzle',
                'constraint' => '^1.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::httpInteropUriFactory',
                'testing' => false,
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'laminas/laminas-diactoros',
                'constraint' => '^2.0 || ^3.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::laminasUriFactory',
                'testing' => false,
                'bounds' => [
                    ['2.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'slim/psr7',
                'constraint' => '^1.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::slimUriFactory',
                'testing' => false,
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'typo3/cms-core',
                'constraint' => '^11.0 || ^12.0 || ^13.0 || ^14.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::typo3UriFactory',
                'testing' => false,
                'bounds' => [
                    ['11.0.0.0-dev', '>=', '15.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'nimbly/capsule',
                'constraint' => '^2.0 || ^3.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::nimblyUriFactory',
                'testing' => false,
                'bounds' => [
                    ['2.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'tuupola/http-factory',
                'constraint' => '^1.0.2',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::tuupolaUriFactory',
                'testing' => false,
                'bounds' => [
                    ['1.0.2.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'httpsoft/http-message',
                'constraint' => '^1.0.4',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::httpSoftUriFactory',
                'testing' => false,
                'bounds' => [
                    ['1.0.4.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'neos/http-factories',
                'constraint' => '^7.0 || ^8.0 || ^9.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::neosUriFactory',
                'testing' => false,
                'bounds' => [
                    ['7.0.0.0-dev', '>=', '10.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'league/uri',
                'constraint' => '^6.4 || ^7.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::leagueUri',
                'testing' => false,
                'bounds' => [
                    ['6.4.0.0-dev', '>=', '8.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'phrity/net-uri',
                'constraint' => '^1.0 || ^2.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr17::phrity',
                'testing' => false,
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '3.0.0.0-dev', '<'],
                ],
            ],
        ],
        'Psr\\Http\\Client\\ClientInterface' => [
            [
                'package' => 'psr-mock/http-client-implementation',
                'constraint' => '^1.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr18::psrMock',
                'testing' => true,
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'php-http/mock-client',
                'constraint' => '^1.5',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr18::phpHttpMock',
                'testing' => true,
                'bounds' => [
                    ['1.5.0.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'guzzlehttp/guzzle',
                'constraint' => '^7.0 || ^8.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr18::guzzle',
                'testing' => false,
                'bounds' => [
                    ['7.0.0.0-dev', '>=', '9.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'symfony/http-client',
                'constraint' => '^4.3 || ^5.0 || ^6.0 || ^7.0 || ^8.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr18::symfony',
                'testing' => false,
                'bounds' => [
                    ['4.3.0.0-dev', '>=', '9.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'php-http/guzzle7-adapter',
                'constraint' => '^0.1 || ^1.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr18::guzzle7Adapter',
                'testing' => false,
                'bounds' => [
                    ['0.1.0.0-dev', '>=', '0.2.0.0-dev', '<'],
                    ['1.0.0.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'php-http/curl-client',
                'constraint' => '^2.1',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr18::curl',
                'testing' => false,
                'bounds' => [
                    ['2.1.0.0-dev', '>=', '3.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'kriswallsmith/buzz',
                'constraint' => '^1.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr18::buzz',
                'testing' => false,
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'php-http/socket-client',
                'constraint' => '^2.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr18::socket',
                'testing' => false,
                'bounds' => [
                    ['2.0.0.0-dev', '>=', '3.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'voku/httpful',
                'constraint' => '^2.2 || ^3.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr18::httpful',
                'testing' => false,
                'bounds' => [
                    ['2.2.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'joomla/http',
                'constraint' => '^3.0 || ^4.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr18::joomla',
                'testing' => false,
                'bounds' => [
                    ['3.0.0.0-dev', '>=', '5.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'nimbly/shuttle',
                'constraint' => '^1.0 || ^2.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr18::shuttle',
                'testing' => false,
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '3.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'art4/requests-psr18-adapter',
                'constraint' => '^1.0.1',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr18::art4',
                'testing' => false,
                'bounds' => [
                    ['1.0.1.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'cakephp/http',
                'constraint' => '^4.0 || ^5.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr18::cake',
                'testing' => false,
                'bounds' => [
                    ['4.0.0.0-dev', '>=', '6.0.0.0-dev', '<'],
                ],
            ],
        ],
        'Psr\\Clock\\ClockInterface' => [
            [
                'package' => 'nesbot/carbon',
                'constraint' => '^2.69 || ^3.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr20::carbon',
                'testing' => false,
                'bounds' => [
                    ['2.69.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'symfony/clock',
                'constraint' => '^6.3 || ^7.0 || ^8.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr20::symfony',
                'testing' => false,
                'bounds' => [
                    ['6.3.0.0-dev', '>=', '9.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'symfony/symfony',
                'constraint' => '^6.3 || ^7.0 || ^8.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr20::symfonyFramework',
                'testing' => false,
                'bounds' => [
                    ['6.3.0.0-dev', '>=', '9.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'lcobucci/clock',
                'constraint' => '^2.3 || ^3.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr20::lcobucci',
                'testing' => false,
                'bounds' => [
                    ['2.3.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'beste/clock',
                'constraint' => '^2.3 || ^3.0 || ^4.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr20::beste',
                'testing' => false,
                'bounds' => [
                    ['2.3.0.0-dev', '>=', '5.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'sanmai/duoclock',
                'constraint' => '^0.1',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr20::duoClock',
                'testing' => false,
                'bounds' => [
                    ['0.1.0.0-dev', '>=', '0.2.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'cakephp/chronos',
                'constraint' => '^3.1',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr20::chronos',
                'testing' => false,
                'bounds' => [
                    ['3.1.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'okvpn/clock-lts',
                'constraint' => '^1.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr20::okvpn',
                'testing' => false,
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'eventsauce/clock',
                'constraint' => '^1.2',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr20::eventSauce',
                'testing' => false,
                'bounds' => [
                    ['1.2.0.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'wikimedia/timestamp',
                'constraint' => '^5.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr20::wikimedia',
                'testing' => false,
                'bounds' => [
                    ['5.0.0.0-dev', '>=', '6.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'ergebnis/clock',
                'constraint' => '^2.9',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr20::ergebnis',
                'testing' => false,
                'bounds' => [
                    ['2.9.0.0-dev', '>=', '3.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'lendable/clock',
                'constraint' => '^2.2 || ^3.0 || ^4.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr20::lendable',
                'testing' => false,
                'bounds' => [
                    ['2.2.0.0-dev', '>=', '5.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'orisai/clock',
                'constraint' => '^1.1',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr20::orisai',
                'testing' => false,
                'bounds' => [
                    ['1.1.0.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'arokettu/system-clock',
                'constraint' => '^2.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr20::arokettu',
                'testing' => false,
                'bounds' => [
                    ['2.0.0.0-dev', '>=', '3.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'bag2/clock',
                'constraint' => '^1.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr20::bag2',
                'testing' => false,
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'nexusphp/clock',
                'constraint' => '^1.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr20::nexus',
                'testing' => false,
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'tempest/clock',
                'constraint' => '^1.0 || ^2.0 || ^3.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr20::tempest',
                'testing' => false,
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'tempest/framework',
                'constraint' => '^1.0 || ^2.0 || ^3.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr20::tempestFramework',
                'testing' => false,
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
        ],
        'Psr\\Log\\LoggerInterface' => [
            [
                'package' => 'colinodell/psr-testlogger',
                'constraint' => '^1.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr3::colinodell',
                'testing' => true,
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'metasyntactical/inmemory-logger',
                'constraint' => '^2.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr3::inMemory',
                'testing' => true,
                'bounds' => [
                    ['2.0.0.0-dev', '>=', '3.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'fig/log-test',
                'constraint' => '^1.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr3::figTest',
                'testing' => true,
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'apix/log',
                'constraint' => '^1.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr3::apix',
                'testing' => false,
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
        ],
        'Psr\\Cache\\CacheItemPoolInterface' => [
            [
                'package' => 'cache/array-adapter',
                'constraint' => '^1.0 || ^2.0 || ^3.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr6::arrayAdapter',
                'testing' => false,
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'tedivm/stash',
                'constraint' => '^0.16 || ^0.17 || ^0.18 || ^1.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr6::stash',
                'testing' => false,
                'bounds' => [
                    ['0.16.0.0-dev', '>=', '0.19.0.0-dev', '<'],
                    ['1.0.0.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'cache/apcu-adapter',
                'constraint' => '^1.0 || ^2.0 || ^3.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr6::apcuAdapter',
                'testing' => false,
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'cache/void-adapter',
                'constraint' => '^1.0 || ^2.0 || ^3.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr6::voidAdapter',
                'testing' => false,
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'beste/in-memory-cache',
                'constraint' => '^1.1',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr6::besteInMemory',
                'testing' => false,
                'bounds' => [
                    ['1.1.0.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
        ],
        'Psr\\SimpleCache\\CacheInterface' => [
            [
                'package' => 'cache/array-adapter',
                'constraint' => '^1.0 || ^2.0 || ^3.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr6::arrayAdapter',
                'testing' => false,
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'cache/apcu-adapter',
                'constraint' => '^1.0 || ^2.0 || ^3.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr6::apcuAdapter',
                'testing' => false,
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'cache/void-adapter',
                'constraint' => '^1.0 || ^2.0 || ^3.0',
                'build' => 'PsrDiscovery\\Internal\\Providers\\Psr6::voidAdapter',
                'testing' => false,
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
        ],
    ];

    public const array HINTS = [
        'Psr\\Container\\ContainerInterface' => [
            [
                'package' => 'laravel/framework',
                'constraint' => '^12.0 || ^13.0',
                'bounds' => [
                    ['12.0.0.0-dev', '>=', '14.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'illuminate/container',
                'constraint' => '^12.0 || ^13.0',
                'bounds' => [
                    ['12.0.0.0-dev', '>=', '14.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'symfony/symfony',
                'constraint' => '^3.3 || ^4.0 || ^5.0 || ^6.0 || ^7.0 || ^8.0',
                'bounds' => [
                    ['3.3.0.0-dev', '>=', '9.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'symfony/dependency-injection',
                'constraint' => '^3.3 || ^4.0 || ^5.0 || ^6.0 || ^7.0 || ^8.0',
                'bounds' => [
                    ['3.3.0.0-dev', '>=', '9.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'league/container',
                'constraint' => '^3.0 || ^4.0 || ^5.0',
                'bounds' => [
                    ['3.0.0.0-dev', '>=', '6.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'laminas/laminas-servicemanager',
                'constraint' => '^3.3 || ^4.0',
                'bounds' => [
                    ['3.3.0.0-dev', '>=', '5.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'php-di/php-di',
                'constraint' => '^6.0 || ^7.0',
                'bounds' => [
                    ['6.0.0.0-dev', '>=', '8.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'yiisoft/di',
                'constraint' => '^1.0',
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'silverstripe/framework',
                'constraint' => '^4.0 || ^5.0 || ^6.0',
                'bounds' => [
                    ['4.0.0.0-dev', '>=', '7.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'aura/di',
                'constraint' => '^4.0 || ^5.0',
                'bounds' => [
                    ['4.0.0.0-dev', '>=', '6.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'joomla/di',
                'constraint' => '^3.0 || ^4.0',
                'bounds' => [
                    ['3.0.0.0-dev', '>=', '5.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'spiral/core',
                'constraint' => '^3.0',
                'bounds' => [
                    ['3.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'internal/container',
                'constraint' => '^1.0',
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'topthink/think-container',
                'constraint' => '^2.0 || ^3.0',
                'bounds' => [
                    ['2.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'contributte/psr11-container-interface',
                'constraint' => '^0.4 || ^0.5 || ^0.6 || ^0.7',
                'bounds' => [
                    ['0.4.0.0-dev', '>=', '0.8.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'firehed/container',
                'constraint' => '^1.0',
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'tempest/framework',
                'constraint' => '^3.4',
                'bounds' => [
                    ['3.4.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'tempest/container',
                'constraint' => '^3.4',
                'bounds' => [
                    ['3.4.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'pimple/pimple',
                'constraint' => '^3.2',
                'bounds' => [
                    ['3.2.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'sanmai/di-container',
                'constraint' => '^0.1 || ^0.2',
                'bounds' => [
                    ['0.1.0.0-dev', '>=', '0.3.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'laminas/laminas-di',
                'constraint' => '^3.10',
                'bounds' => [
                    ['3.10.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'hyperf/di',
                'constraint' => '^3.0',
                'bounds' => [
                    ['3.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
        ],
        'Psr\\EventDispatcher\\EventDispatcherInterface' => [
            [
                'package' => 'symfony/event-dispatcher',
                'constraint' => '^4.3 || ^5.0 || ^6.0 || ^7.0 || ^8.0',
                'bounds' => [
                    ['4.3.0.0-dev', '>=', '9.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'league/event',
                'constraint' => '^3.0',
                'bounds' => [
                    ['3.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'yiisoft/event-dispatcher',
                'constraint' => '^1.0',
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'carlosas/simple-event-dispatcher',
                'constraint' => '^0.1.0 || ^0.2',
                'bounds' => [
                    ['0.1.0.0-dev', '>=', '0.3.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'hyperf/event',
                'constraint' => '^3.0',
                'bounds' => [
                    ['3.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'typo3/cms-core',
                'constraint' => '^11.0 || ^12.0 || ^13.0 || ^14.0',
                'bounds' => [
                    ['11.0.0.0-dev', '>=', '15.0.0.0-dev', '<'],
                ],
            ],
        ],
        'Psr\\SimpleCache\\CacheInterface' => [
            [
                'package' => 'laravel/framework',
                'constraint' => '^12.0 || ^13.0',
                'bounds' => [
                    ['12.0.0.0-dev', '>=', '14.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'illuminate/cache',
                'constraint' => '^12.0 || ^13.0',
                'bounds' => [
                    ['12.0.0.0-dev', '>=', '14.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'symfony/cache',
                'constraint' => '^3.3 || ^4.0 || ^5.0 || ^6.0 || ^7.0 || ^8.0',
                'bounds' => [
                    ['3.3.0.0-dev', '>=', '9.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'symfony/symfony',
                'constraint' => '^3.3 || ^4.0 || ^5.0 || ^6.0 || ^7.0 || ^8.0',
                'bounds' => [
                    ['3.3.0.0-dev', '>=', '9.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'cakephp/cakephp',
                'constraint' => '^4.0 || ^5.0',
                'bounds' => [
                    ['4.0.0.0-dev', '>=', '6.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'cakephp/cache',
                'constraint' => '^4.0 || ^5.0',
                'bounds' => [
                    ['4.0.0.0-dev', '>=', '6.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'laminas/laminas-cache',
                'constraint' => '^3.0 || ^4.0',
                'bounds' => [
                    ['3.0.0.0-dev', '>=', '5.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'neos/cache',
                'constraint' => '^7.0 || ^8.0 || ^9.0',
                'bounds' => [
                    ['7.0.0.0-dev', '>=', '10.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'nette/caching',
                'constraint' => '^3.3.1 || ^4.0',
                'bounds' => [
                    ['3.3.1.0-dev', '>=', '5.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'spiral/cache',
                'constraint' => '^3.0',
                'bounds' => [
                    ['3.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'hyperf/cache',
                'constraint' => '^2.0 || ^3.0',
                'bounds' => [
                    ['2.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'yiisoft/cache',
                'constraint' => '^1.0 || ^2.0 || ^3.0',
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'yiisoft/cache-file',
                'constraint' => '^1.0 || ^2.0 || ^3.0',
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'yiisoft/cache-redis',
                'constraint' => '^1.0 || ^2.0',
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '3.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'yiisoft/cache-db',
                'constraint' => '^1.0',
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'yiisoft/cache-apcu',
                'constraint' => '^1.0',
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'yiisoft/cache-memcached',
                'constraint' => '^1.0 || ^2.0',
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '3.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'cache/filesystem-adapter',
                'constraint' => '^1.0 || ^2.0 || ^3.0',
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'cache/redis-adapter',
                'constraint' => '^1.0 || ^2.0 || ^3.0',
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'cache/predis-adapter',
                'constraint' => '^1.0 || ^2.0 || ^3.0',
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'cache/memcached-adapter',
                'constraint' => '^1.0 || ^2.0 || ^3.0',
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'cache/memcache-adapter',
                'constraint' => '^1.0 || ^2.0 || ^3.0',
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'cache/doctrine-adapter',
                'constraint' => '^1.0 || ^2.0 || ^3.0',
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'cache/mongodb-adapter',
                'constraint' => '^1.0 || ^2.0 || ^3.0',
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'cache/illuminate-adapter',
                'constraint' => '^0.4 || ^1.0 || ^2.0',
                'bounds' => [
                    ['0.4.0.0-dev', '>=', '0.5.0.0-dev', '<'],
                    ['1.0.0.0-dev', '>=', '3.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'cache/chain-adapter',
                'constraint' => '^2.0',
                'bounds' => [
                    ['2.0.0.0-dev', '>=', '3.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'phpfastcache/phpfastcache',
                'constraint' => '^9.0',
                'bounds' => [
                    ['9.0.0.0-dev', '>=', '10.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'matthiasmullie/scrapbook',
                'constraint' => '^1.4',
                'bounds' => [
                    ['1.4.0.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'voku/simple-cache',
                'constraint' => '^4.0 || ^5.0 || ^6.0',
                'bounds' => [
                    ['4.0.0.0-dev', '>=', '7.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'sabre/cache',
                'constraint' => '^1.0 || ^2.0',
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '3.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'chillerlan/php-cache',
                'constraint' => '^4.0 || ^5.0',
                'bounds' => [
                    ['4.0.0.0-dev', '>=', '6.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'desarrolla2/cache',
                'constraint' => '^3.0',
                'bounds' => [
                    ['3.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'kodus/file-cache',
                'constraint' => '^1.0 || ^2.0',
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '3.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'cache/simple-cache-bridge',
                'constraint' => '^1.0 || ^2.0',
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '3.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'topthink/framework',
                'constraint' => '^6.0 || ^8.0',
                'bounds' => [
                    ['6.0.0.0-dev', '>=', '7.0.0.0-dev', '<'],
                    ['8.0.0.0-dev', '>=', '9.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'spiral/roadrunner-kv',
                'constraint' => '^2.0 || ^3.0 || ^4.0',
                'bounds' => [
                    ['2.0.0.0-dev', '>=', '5.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'roadrunner/kv',
                'constraint' => '^4.5',
                'bounds' => [
                    ['4.5.0.0-dev', '>=', '5.0.0.0-dev', '<'],
                ],
            ],
        ],
        'Psr\\Http\\Message\\ServerRequestFactoryInterface' => [
            [
                'package' => 'neos/http-factories',
                'constraint' => '^7.0 || ^8.0 || ^9.0',
                'bounds' => [
                    ['7.0.0.0-dev', '>=', '10.0.0.0-dev', '<'],
                ],
            ],
        ],
        'Psr\\Http\\Client\\ClientInterface' => [
            [
                'package' => 'tempest/http-client',
                'constraint' => '^1.0 || ^2.0 || ^3.0',
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'tempest/framework',
                'constraint' => '^1.0 || ^2.0 || ^3.0',
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
        ],
        'Psr\\Clock\\ClockInterface' => [
            [
                'package' => 'aeon-php/calendar',
                'constraint' => '^1.0.11',
                'bounds' => [
                    ['1.0.11.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
        ],
        'Psr\\Log\\LoggerInterface' => [
            [
                'package' => 'yiisoft/log',
                'constraint' => '^1.0 || ^2.0',
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '3.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'graylog2/gelf-php',
                'constraint' => '^1.2 || ^2.0',
                'bounds' => [
                    ['1.2.0.0-dev', '>=', '3.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'monolog/monolog',
                'constraint' => '^1.11 || ^2.0 || ^3.0',
                'bounds' => [
                    ['1.11.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'google/cloud-logging',
                'constraint' => '^1.22 || ^2.0',
                'bounds' => [
                    ['1.22.0.0-dev', '>=', '3.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'neos/flow-log',
                'constraint' => '^7.0 || ^8.0 || ^9.0',
                'bounds' => [
                    ['7.0.0.0-dev', '>=', '10.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'symfony/http-kernel',
                'constraint' => '^3.4 || ^4.0 || ^5.0 || ^6.0 || ^7.0 || ^8.0',
                'bounds' => [
                    ['3.4.0.0-dev', '>=', '9.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'symfony/console',
                'constraint' => '^3.4 || ^4.0 || ^5.0 || ^6.0 || ^7.0 || ^8.0',
                'bounds' => [
                    ['3.4.0.0-dev', '>=', '9.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'illuminate/log',
                'constraint' => '^12.0 || ^13.0',
                'bounds' => [
                    ['12.0.0.0-dev', '>=', '14.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'cakephp/log',
                'constraint' => '^4.0 || ^5.0',
                'bounds' => [
                    ['4.0.0.0-dev', '>=', '6.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'tempest/log',
                'constraint' => '^1.0 || ^2.0 || ^3.0',
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'tempest/framework',
                'constraint' => '^1.0 || ^2.0 || ^3.0',
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'drupal/core',
                'constraint' => '^11.0 || ^12.0',
                'bounds' => [
                    ['11.0.0.0-dev', '>=', '13.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'codeigniter4/framework',
                'constraint' => '^4.0',
                'bounds' => [
                    ['4.0.0.0-dev', '>=', '5.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'typo3/cms-core',
                'constraint' => '^11.0 || ^12.0 || ^13.0 || ^14.0',
                'bounds' => [
                    ['11.0.0.0-dev', '>=', '15.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'topthink/framework',
                'constraint' => '^6.0 || ^8.0',
                'bounds' => [
                    ['6.0.0.0-dev', '>=', '7.0.0.0-dev', '<'],
                    ['8.0.0.0-dev', '>=', '9.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'consolidation/log',
                'constraint' => '^1.0 || ^2.0 || ^3.0',
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'rollbar/rollbar',
                'constraint' => '^3.0 || ^4.0',
                'bounds' => [
                    ['3.0.0.0-dev', '>=', '5.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'tracy/tracy',
                'constraint' => '^2.6',
                'bounds' => [
                    ['2.6.0.0-dev', '>=', '3.0.0.0-dev', '<'],
                ],
            ],
        ],
        'Psr\\Cache\\CacheItemPoolInterface' => [
            [
                'package' => 'symfony/cache',
                'constraint' => '^3.1 || ^4.0 || ^5.0 || ^6.0 || ^7.0 || ^8.0',
                'bounds' => [
                    ['3.1.0.0-dev', '>=', '9.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'symfony/symfony',
                'constraint' => '^3.1.4 || ^4.0 || ^5.0 || ^6.0 || ^7.0 || ^8.0',
                'bounds' => [
                    ['3.1.4.0-dev', '>=', '9.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'laminas/laminas-cache',
                'constraint' => '^3.0 || ^4.0',
                'bounds' => [
                    ['3.0.0.0-dev', '>=', '5.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'cache/filesystem-adapter',
                'constraint' => '^1.0 || ^2.0 || ^3.0',
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'cache/redis-adapter',
                'constraint' => '^1.0 || ^2.0 || ^3.0',
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'cache/predis-adapter',
                'constraint' => '^1.0 || ^2.0 || ^3.0',
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'cache/memcached-adapter',
                'constraint' => '^1.0 || ^2.0 || ^3.0',
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'matthiasmullie/scrapbook',
                'constraint' => '^1.0',
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'neos/cache',
                'constraint' => '^7.0 || ^8.0 || ^9.0',
                'bounds' => [
                    ['7.0.0.0-dev', '>=', '10.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'apix/cache',
                'constraint' => '^1.2',
                'bounds' => [
                    ['1.2.0.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'cache/chain-adapter',
                'constraint' => '^1.0 || ^2.0',
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '3.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'cache/doctrine-adapter',
                'constraint' => '^1.0 || ^2.0 || ^3.0',
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'cache/memcache-adapter',
                'constraint' => '^1.0 || ^2.0 || ^3.0',
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'psx/cache',
                'constraint' => '^1.0',
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '2.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'cache/mongodb-adapter',
                'constraint' => '^1.0 || ^2.0 || ^3.0',
                'bounds' => [
                    ['1.0.0.0-dev', '>=', '4.0.0.0-dev', '<'],
                ],
            ],
            [
                'package' => 'phpfastcache/phpfastcache',
                'constraint' => '^9.0',
                'bounds' => [
                    ['9.0.0.0-dev', '>=', '10.0.0.0-dev', '<'],
                ],
            ],
        ],
    ];
}
