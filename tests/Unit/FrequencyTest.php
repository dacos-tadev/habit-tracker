<?php

namespace Tests\Unit;

use App\Domain\Frequency;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

class FrequencyTest extends TestCase
{
    public function test_it_includes_the_days_it_is_built_with(): void
    {
        $frequency = new Frequency([5, 1, 3]);

        $this->assertSame([1, 3, 5], array_values(array_filter(Frequency::EVERY_DAY, $frequency->includes(...))));
    }

    public function test_it_survives_the_trip_to_the_database(): void
    {
        $frequency = new Frequency([2, 7]);

        $this->assertEquals($frequency, Frequency::fromBits($frequency->bits()));
    }

    /**
     * @param  list<int>  $days
     */
    #[TestWith([[]])]
    #[TestWith([[0]])]
    #[TestWith([[1, 8]])]
    public function test_it_needs_days_from_1_to_7(array $days): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Frequency($days);
    }

    public function test_a_monthly_frequency_has_no_days_and_any_day_can_be_done(): void
    {
        $frequency = Frequency::monthly();

        $this->assertTrue($frequency->isMonthly());
        $this->assertNull($frequency->bits());
        $this->assertEquals($frequency, Frequency::fromBits(null));
        $this->assertTrue($frequency->includes(1) && $frequency->includes(7));
        $this->assertSame([[], 'monthly'], [$frequency->days(), $frequency->code()]);
        $this->assertFalse($frequency->equals(new Frequency(Frequency::EVERY_DAY)));
    }
}
