<?php

namespace Nakatsinho\EmolaMv\Tests;

use Nakatsinho\EmolaMv\Facades\Emola;
use Nakatsinho\EmolaMv\Transaction;
use PHPUnit\Framework\Attributes\Test;

class EmolaTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Emola::fake();
    }

    protected function tearDown(): void
    {
        Emola::reset();
        parent::tearDown();
    }

    #[Test]
    public function it_resolves_from_the_service_container(): void
    {
        $this->assertInstanceOf(\Nakatsinho\EmolaMv\Emola::class, $this->app->make('emola'));
    }

    #[Test]
    public function c2b_fake_returns_successful_transaction(): void
    {
        $result = Emola::c2b(100.00, '258840000000', 'TXN001', 'REF001', 'Pagamento de 100 MZN');

        $this->assertInstanceOf(Transaction::class, $result);

        $array = $result->toArray();
        $this->assertIsArray($array);
        $this->assertArrayHasKey('error', $array);
        $this->assertArrayHasKey('original', $array);
        $this->assertArrayHasKey('gwtransid', $array);
        $this->assertEquals(0, $array['error']);
        $this->assertNotEmpty($array['gwtransid']);
    }

    #[Test]
    public function b2c_fake_returns_successful_transaction(): void
    {
        $result = Emola::b2c(50.00, '258840000001', 'TXN002', 'Disbursement to client');

        $this->assertInstanceOf(Transaction::class, $result);

        $array = $result->toArray();
        $this->assertEquals(0, $array['error']);
        $this->assertArrayHasKey('requestId', $array['original']);
    }

    #[Test]
    public function fake_with_error_code_returns_error_response(): void
    {
        Emola::reset();
        Emola::fake('6003', 'Login failed');

        $result = Emola::c2b(100.00, '258840000000', 'TXN003', 'REF003', 'Test');

        $array = $result->toArray();
        $this->assertEquals('6003', $array['error']);
        $this->assertEmpty($array['original']);
    }

    #[Test]
    public function transaction_to_array_returns_correct_structure(): void
    {
        $result = Emola::c2b(200.00, '258840000002', 'TXN004', 'REF004', 'Test payment');
        $array = $result->toArray();

        $this->assertArrayHasKey('errorCode', $array['original']);
        $this->assertArrayHasKey('message', $array['original']);
        $this->assertArrayHasKey('requestId', $array['original']);
        $this->assertEquals('Successfully', $array['original']['message']);
    }
}
