<?php

declare(strict_types=1);

/*
 * Contao DSB Bundle
 *
 * @license proprietary
 */

namespace Schachbulle\DsbBundle\Tests\Helper;

use PHPUnit\Framework\TestCase;
use Schachbulle\DsbBundle\Helper\Helper;

/**
 * Prueft, dass generateCssString unter PHP 8 keine Warnungen mehr erzeugt.
 */
class HelperTest extends TestCase
{
    /**
     * @var int
     */
    private $errorReporting;

    protected function setUp(): void
    {
        parent::setUp();

        // Jede Notice/Warning soll den Test scheitern lassen
        $this->errorReporting = error_reporting(E_ALL);

        set_error_handler(
            static function (int $severity, string $message, string $file, int $line): bool {
                throw new \ErrorException($message, 0, $severity, $file, $line);
            }
        );
    }

    protected function tearDown(): void
    {
        restore_error_handler();
        error_reporting($this->errorReporting);

        parent::tearDown();
    }

    public function testReturnsEmptyStringWithoutImage(): void
    {
        $this->assertSame('', Helper::generateCssString(null, 'teaser_1'));
        $this->assertSame('', Helper::generateCssString([], 'teaser_1'));
        $this->assertSame('', Helper::generateCssString(['img' => []], 'teaser_1'));
    }

    public function testHandlesImageWithoutSrcsetAndSources(): void
    {
        // Genau dieser Fall erzeugte frueher "Undefined array key" Warnungen
        $css = Helper::generateCssString(['img' => ['src' => 'assets/a.jpg']], 'teaser_1');

        $this->assertStringContainsString("#teaser_1::before{background-image: url('assets/a.jpg');}", $css);
    }

    public function testCreatesMediaQueriesFromSrcset(): void
    {
        $css = Helper::generateCssString(
            [
                'img' => [
                    'src' => 'assets/a.jpg',
                    'srcset' => 'assets/a.jpg 1x, assets/a2.jpg 2x',
                ],
            ],
            'teaser_1'
        );

        $this->assertStringContainsString('-webkit-min-device-pixel-ratio: 1', $css);
        $this->assertStringContainsString('-webkit-min-device-pixel-ratio: 2', $css);
        $this->assertStringContainsString("url('assets/a2.jpg')", $css);
    }

    public function testHandlesSourcesWithoutDensity(): void
    {
        $css = Helper::generateCssString(
            [
                'img' => ['src' => 'assets/a.jpg'],
                'sources' => [
                    ['src' => 'assets/wide.jpg', 'media' => '(min-width: 1200px)'],
                ],
            ],
            'teaser_1'
        );

        // Ohne srcset wird keine Regel erzeugt, aber auch keine Warnung
        $this->assertStringContainsString('assets/a.jpg', $css);
    }

    public function testHandlesSourcesWithDensity(): void
    {
        $css = Helper::generateCssString(
            [
                'img' => ['src' => 'assets/a.jpg'],
                'sources' => [
                    [
                        'src' => 'assets/wide.jpg',
                        'media' => '(min-width: 1200px)',
                        'srcset' => 'assets/wide.jpg 1x, assets/wide2.jpg 1.5x',
                    ],
                ],
            ],
            'teaser_1'
        );

        $this->assertStringContainsString('@media (min-width: 1200px) and (-webkit-min-device-pixel-ratio: 1.5)', $css);
    }

    public function testIgnoresMalformedSources(): void
    {
        $css = Helper::generateCssString(
            [
                'img' => ['src' => 'assets/a.jpg', 'srcset' => null],
                'sources' => 'kein array',
            ],
            'teaser_1'
        );

        $this->assertStringContainsString('assets/a.jpg', $css);
    }
}
