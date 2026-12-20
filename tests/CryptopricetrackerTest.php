<?php
/**
 * Tests for cryptopricetracker
 */

use PHPUnit\Framework\TestCase;
use Cryptopricetracker\Cryptopricetracker;

class CryptopricetrackerTest extends TestCase {
    private Cryptopricetracker $instance;

    protected function setUp(): void {
        $this->instance = new Cryptopricetracker(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Cryptopricetracker::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
