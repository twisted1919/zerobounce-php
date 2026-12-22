<?php

declare(strict_types=1);

namespace ZeroBounce\Test;

use PHPUnit\Framework\TestCase;
use ZeroBounce\Api;
use ZeroBounce\ApiInterface;
use ZeroBounce\HttpClient\HttpClient;
use ZeroBounce\Response\CreditsResponse;
use ZeroBounce\Response\ValidateResponse;

/**
 * Class AutoloadTest
 *
 * Sends no request and needs no real api key.
 *
 * @package ZeroBounce\Test
 */
class AutoloadTest extends TestCase
{
    final public function testClassesLoad(): void
    {
        $classes = [Api::class, HttpClient::class, CreditsResponse::class, ValidateResponse::class];

        foreach ($classes as $class) {
            $this->assertTrue(class_exists($class), $class . ' does not load');
        }
    }

    /**
     * @throws \ZeroBounce\Exception\ErrorException
     */
    final public function testClientIsBuilt(): void
    {
        $api = new Api(new HttpClient('key'));

        $this->assertInstanceOf(ApiInterface::class, $api);
    }
}
