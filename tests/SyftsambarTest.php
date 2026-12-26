<?php
/**
 * Tests for SyftSambar
 */

use PHPUnit\Framework\TestCase;
use Syftsambar\Syftsambar;

class SyftsambarTest extends TestCase {
    private Syftsambar $instance;

    protected function setUp(): void {
        $this->instance = new Syftsambar(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Syftsambar::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
