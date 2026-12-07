<?php

namespace Tests\Unit\Support;

use App\Support\BangladeshPhone;
use PHPUnit\Framework\TestCase;

final class BangladeshPhoneTest extends TestCase
{
    public function test_it_normalizes_supported_bangladesh_phone_formats(): void
    {
        self::assertSame('01862004888', BangladeshPhone::normalize('01862004888'));
        self::assertSame('01862004888', BangladeshPhone::normalize('+880 1862-004888'));
        self::assertSame('01862004888', BangladeshPhone::normalize('8801862004888'));
        self::assertSame('01862004888', BangladeshPhone::normalize('১৮৬২০০৪৮৮৮'));
    }

    public function test_it_builds_legacy_lookup_candidates(): void
    {
        self::assertSame([
            '01862004888',
            '8801862004888',
            '+8801862004888',
        ], BangladeshPhone::lookupCandidates('01862004888'));
    }
}
