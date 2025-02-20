<?php

namespace WalkerChiu\MallShelf;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use WalkerChiu\MallShelf\Models\Entities\Catalog;
use WalkerChiu\MallShelf\Models\Entities\Product;
use WalkerChiu\MallShelf\Models\Entities\Stock;
use WalkerChiu\MallShelf\Models\Entities\StockLang;
use WalkerChiu\MorphImage\Models\Entities\Image;

class StockTest extends \Orchestra\Testbench\TestCase
{
    use RefreshDatabase;

    /**
     * Setup the test environment.
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->loadMigrationsFrom(__DIR__ .'/../migrations');
        $this->withFactories(__DIR__ .'/../../src/database/factories');
        $this->withFactories(__DIR__ .'/../../../php-morph-image/src/database/factories');
    }

    /**
     * To load your package service provider, override the getPackageProviders.
     *
     * @param \Illuminate\Foundation\Application  $app
     * @return Array
     */
    protected function getPackageProviders($app)
    {
        return [\WalkerChiu\Core\CoreServiceProvider::class,
                \WalkerChiu\MallShelf\MallShelfServiceProvider::class,
                \WalkerChiu\MorphImage\MorphImageServiceProvider::class];
    }

    /**
     * Define environment setup.
     *
     * @param \Illuminate\Foundation\Application  $app
     * @return void
     */
    protected function getEnvironmentSetUp($app)
    {
    }

    /**
     * A basic functional test on Stock.
     *
     * For WalkerChiu\MallShelf\Models\Entities\Stock
     *     WalkerChiu\MallShelf\Models\Observers\StockObserver
     * 
     * @return void
     */
    public function testStock()
    {
        // Config
        Config::set('wk-core.onoff.core-lang_core', 0);
        Config::set('wk-mall-shelf.onoff.core-lang_core', 0);
        Config::set('wk-core.lang_log', 1);
        Config::set('wk-mall-shelf.lang_log', 1);
        Config::set('wk-core.soft_delete', 1);
        Config::set('wk-mall-shelf.soft_delete', 1);

        // Give
        $db_product = factory(Product::class)->create();
        $db_catalog = factory(Catalog::class)->create(['product_id' => $db_product->id]);

        // Null catalog_id and Null product_id
            // Give
            factory(Stock::class)->create(['product_id' => null, 'catalog_id' => null]);
            // When
            $records = Stock::all();
            // Then
            $this->assertCount(1, $records);

        // Null product_id
            factory(Stock::class)->create(['product_id' => null, 'catalog_id' => $db_catalog->id]);
            // When
            $records = Stock::all();
            // Then
            $this->assertCount(2, $records);

        // Give
        $db_morph_1 = factory(Stock::class)->create(['product_id' => $db_product->id, 'catalog_id' => $db_catalog->id]);
        $db_morph_2 = factory(Stock::class)->create(['product_id' => $db_product->id, 'catalog_id' => $db_catalog->id]);
        $db_morph_3 = factory(Stock::class)->create(['product_id' => $db_product->id, 'catalog_id' => $db_catalog->id, 'is_enabled' => 1]);

        // Get Parents
            // Then
            $this->assertInstanceOf(Catalog::class, $db_morph_1->catalog);
            $this->assertInstanceOf(Product::class, $db_morph_1->product);

        // Get records after creation
            // When
            $records = Stock::all();
            // Then
            $this->assertCount(5, $records);

        // Delete someone
            // When
            $db_morph_2->delete();
            $records = Stock::all();
            // Then
            $this->assertCount(4, $records);

        // Resotre someone
            // When
            Stock::withTrashed()
                   ->find($db_morph_2->id)
                   ->restore();
            $record_2 = Stock::find($db_morph_2->id);
            $records = Stock::all();
            // Then
            $this->assertNotNull($record_2);
            $this->assertCount(5, $records);

        // Return Lang class
            // When
            $class = $record_2->lang();
            // Then
            $this->assertEquals($class, StockLang::class);

        // Scope query on enabled records
            // When
            $records = Stock::ofEnabled()
                            ->get();
            // Then
            $this->assertCount(1, $records);

        // Scope query on disabled records
            // When
            $records = Stock::ofDisabled()
                            ->get();
            // Then
            $this->assertCount(4, $records);
    }

    /**
     * Unit test on Relations about images.
     *
     * For WalkerChiu\MallShelf\Models\Entities\Stock
     * 
     * @return void
     */
    public function testRelationOfImages()
    {
        // Config
        Config::set('wk-core.onoff.core-lang_core', 0);
        Config::set('wk-mall-shelf.onoff.core-lang_core', 0);
        Config::set('wk-core.lang_log', 1);
        Config::set('wk-mall-shelf.lang_log', 1);
        Config::set('wk-core.soft_delete', 1);
        Config::set('wk-mall-shelf.soft_delete', 1);

        // Give
        $db_product = factory(Product::class)->create();
        $db_catalog = factory(Catalog::class)->create(['product_id' => $db_product->id]);
        $record = factory(Stock::class)->create(['product_id' => $db_product->id, 'catalog_id' => $db_catalog->id]);
        $image  = factory(Image::class)->create();

        // When
        $record->images()->save($image);
        $records = $record->images()->get();
        // Then
        $this->assertCount(1, $records);

        // When
        $morph_type = $records->first()->morph_type;
        // Then
        $this->assertEquals(Stock::class, $morph_type);
    }

    /**
     * Unit test on Relations of covers.
     *
     * For WalkerChiu\MallShelf\Models\Entities\Stock
     * 
     * @return void
     */
    public function testRelationOfCovers()
    {
        // Config
        Config::set('wk-core.onoff.core-lang_core', 0);
        Config::set('wk-mall-shelf.onoff.core-lang_core', 0);
        Config::set('wk-core.lang_log', 1);
        Config::set('wk-mall-shelf.lang_log', 1);
        Config::set('wk-core.soft_delete', 1);
        Config::set('wk-mall-shelf.soft_delete', 1);

        // Give
        $db_product = factory(Product::class)->create();
        $db_catalog = factory(Catalog::class)->create(['product_id' => $db_product->id]);
        $record = factory(Stock::class)->create(['product_id' => $db_product->id, 'catalog_id' => $db_catalog->id]);
        $image_1 = factory(Image::class)->create(['type' => 'cover']);
        $image_2 = factory(Image::class)->create();
        $image_3 = factory(Image::class)->create();

        // When
        $record->images()->save($image_1);
        $record->images()->save($image_2);
        $record->images()->save($image_3);
        $count_images = $record->images()->count();
        $count_covers = $record->covers()->count();
        // Then
        $this->assertInstanceOf(Stock::class, $image_1->morph);
        $this->assertEquals(3, $count_images);
        $this->assertEquals(1, $count_covers);
    }
}
