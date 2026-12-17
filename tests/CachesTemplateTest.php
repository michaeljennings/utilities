<?php

namespace MichaelJennings\Utilities\Tests;

use Michaeljennings\Broker\BrokerServiceProvider;
use MichaelJennings\Utilities\Tests\Fixtures\CacheableItem;
use MichaelJennings\Utilities\Tests\Fixtures\TestRefinery;

class CachesTemplateTest extends TestCase
{
    private TestRefinery $refinery;

    public function loadFixtures()
    {
        $this->refinery = new TestRefinery();
    }

    public function test_caches_the_refined_template()
    {
        $refined = $this->refinery->refine(new CacheableItem());

        $cached = app('cache.store')->tags(['item', 'item.1'])->get('refinery.template.' . TestRefinery::class);

        $this->assertEquals($refined, $cached);
    }

    public function test_does_not_cache_if_the_raw_item_is_not_cacheable()
    {
        $refined = $this->refinery->refine([
            'id' => 1
        ]);

        $cached = app('cache.store')->tags(['item', 'item.1'])->get('refinery.template.' . TestRefinery::class);

        $this->assertSame(['id' => 1], $refined);
        $this->assertNull($cached);
    }

    /**
     * Get package providers.
     *
     * @param  \Illuminate\Foundation\Application  $app
     * @return array
     */
    public function getPackageProviders($app)
    {
        return array_merge(parent::getPackageProviders($app), [
            BrokerServiceProvider::class,
        ]);
    }
}
