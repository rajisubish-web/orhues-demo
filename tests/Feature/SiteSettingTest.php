<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * The "leave blank to use the default" promise the admin makes.
 *
 * Every page editor shows the template's own wording as a field placeholder and
 * tells the client they can clear a field to get it back. That only works if a
 * stored empty string reads as absent.
 */
class SiteSettingTest extends TestCase
{
    use RefreshDatabase;

    private function storeSetting(string $key, ?string $value): void
    {
        SiteSetting::updateOrCreate(
            ['key' => $key],
            ['group' => 'test', 'label' => 'Test', 'value' => $value, 'type' => 'string']
        );

        SiteSetting::flushCache();
    }

    #[Test]
    public function a_cleared_setting_falls_back_to_the_default(): void
    {
        $this->storeSetting('test.label', '');

        $this->assertSame('Built in wording', setting('test.label', 'Built in wording'));
    }

    #[Test]
    public function a_setting_that_has_a_value_wins(): void
    {
        $this->storeSetting('test.label', 'The client typed this');

        $this->assertSame('The client typed this', setting('test.label', 'Built in wording'));
    }

    #[Test]
    public function a_missing_setting_falls_back_to_the_default(): void
    {
        SiteSetting::flushCache();

        $this->assertSame('Built in wording', setting('test.never_saved', 'Built in wording'));
    }

    /** '0' is a real value — toggles are stored as '1' and '0'. */
    #[Test]
    public function the_string_zero_is_not_treated_as_blank(): void
    {
        $this->storeSetting('test.toggle', '0');

        $this->assertSame('0', setting('test.toggle', '1'));
    }

    #[Test]
    public function saving_a_setting_busts_the_forever_cache(): void
    {
        $this->storeSetting('test.label', 'first');
        $this->assertSame('first', setting('test.label'));

        // Through the observer, not a manual flush — this is the path the admin
        // takes, and the cache is rememberForever.
        SiteSetting::where('key', 'test.label')->first()->update(['value' => 'second']);

        $this->assertSame('second', setting('test.label'));
    }
}
