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
    ];

    public const array HINTS = [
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
    ];
}
