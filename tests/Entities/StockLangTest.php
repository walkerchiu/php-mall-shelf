<?php

namespace WalkerChiu\MallShelf;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use WalkerChiu\MallShelf\Models\Entities\Catalog;
use WalkerChiu\MallShelf\Models\Entities\Product;
use WalkerChiu\MallShelf\Models\Entities\Stock;
use WalkerChiu\MallShelf\Models\Entities\StockLang;

class StockLangTest extends \Orchestra\Testbench\TestCase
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
     * A basic functional test on StockLang.
     *
     * For WalkerChiu\Core\Models\Entities\Lang
     *     WalkerChiu\MallShelf\Models\Entities\StockLang
     *
     * @return void
     */
    public function testStockLang()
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
        $db_morph_1 = factory(Stock::class)->create(['product_id' => $db_product->id, 'catalog_id' => $db_catalog->id]);
        $db_morph_2 = factory(Stock::class)->create(['product_id' => $db_product->id, 'catalog_id' => $db_catalog->id]);
        $db_lang_1 = factory(StockLang::class)->create(['morph_id' => $db_morph_1->id, 'morph_type' => Stock::class, 'code' => 'en_us', 'key' => 'name', 'value' => 'Hello']);
        $db_lang_2 = factory(StockLang::class)->create(['morph_id' => $db_morph_1->id, 'morph_type' => Stock::class, 'code' => 'en_us', 'key' => 'description']);
        $db_lang_3 = factory(StockLang::class)->create(['morph_id' => $db_morph_1->id, 'morph_type' => Stock::class, 'code' => 'zh_tw', 'key' => 'description']);
        $db_lang_4 = factory(StockLang::class)->create(['morph_id' => $db_morph_1->id, 'morph_type' => Stock::class, 'code' => 'en_us', 'key' => 'name']);
        $db_lang_5 = factory(StockLang::class)->create(['morph_id' => $db_morph_2->id, 'morph_type' => Stock::class, 'code' => 'en_us', 'key' => 'name']);
        $db_lang_6 = factory(StockLang::class)->create(['morph_id' => $db_morph_2->id, 'morph_type' => Stock::class, 'code' => 'zh_tw', 'key' => 'description']);

        // Get records after creation
            // When
            $records = StockLang::all();
            // Then
            $this->assertCount(6, $records);

        // Get record's morph
            // When
            $record = StockLang::find($db_lang_1->id);
            // Then
            $this->assertNotNull($record);
            $this->assertInstanceOf(Stock::class, $record->morph);

        // Scope query on whereCode
            // When
            $records = StockLang::ofCode('en_us')
                                  ->get();
            // Then
            $this->assertCount(4, $records);

        // Scope query on whereKey
            // When
            $records = StockLang::ofKey('name')
                                  ->get();
            // Then
            $this->assertCount(3, $records);

        // Scope query on whereCodeAndKey
            // When
            $records = StockLang::ofCodeAndKey('en_us', 'name')
                                  ->get();
            // Then
            $this->assertCount(3, $records);

        // Scope query on whereMatch
            // When
            $records = StockLang::ofMatch('en_us', 'name', 'Hello')
                                  ->get();
            // Then
            $this->assertCount(1, $records);
            $this->assertTrue($records->contains('id', $db_lang_1->id));
    }

    /**
     * A basic functional test on StockLang.
     *
     * For WalkerChiu\Core\Models\Entities\LangTrait
     *     WalkerChiu\MallShelf\Models\Entities\StockLang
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
        $db_morph_1 = factory(Stock::class)->create(['product_id' => $db_product->id, 'catalog_id' => $db_catalog->id]);
        $db_morph_2 = factory(Stock::class)->create(['product_id' => $db_product->id, 'catalog_id' => $db_catalog->id]);
        $db_lang_1 = factory(StockLang::class)->create(['morph_id' => $db_morph_1->id, 'morph_type' => Stock::class, 'code' => 'en_us', 'key' => 'name', 'value' => 'Hello']);
        $db_lang_2 = factory(StockLang::class)->create(['morph_id' => $db_morph_1->id, 'morph_type' => Stock::class, 'code' => 'en_us', 'key' => 'description']);
        $db_lang_3 = factory(StockLang::class)->create(['morph_id' => $db_morph_1->id, 'morph_type' => Stock::class, 'code' => 'zh_tw', 'key' => 'description']);
        $db_lang_4 = factory(StockLang::class)->create(['morph_id' => $db_morph_1->id, 'morph_type' => Stock::class, 'code' => 'en_us', 'key' => 'name']);
        $db_lang_5 = factory(StockLang::class)->create(['morph_id' => $db_morph_2->id, 'morph_type' => Stock::class, 'code' => 'en_us', 'key' => 'name']);
        $db_lang_6 = factory(StockLang::class)->create(['morph_id' => $db_morph_2->id, 'morph_type' => Stock::class, 'code' => 'zh_tw', 'key' => 'description']);

        // Get lang of record
            // When
            $record_1 = Stock::find($db_morph_1->id);
            $lang_1   = StockLang::find($db_lang_1->id);
            $lang_4   = StockLang::find($db_lang_4->id);
            // Then
            $this->assertNotNull($record_1);
            $this->assertTrue(!$lang_1->is_current);
            $this->assertTrue($lang_4->is_current);
            $this->assertCount(4, $record_1->langs);
            $this->assertInstanceOf(StockLang::class, $record_1->findLang('en_us', 'name', 'entire'));
            $this->assertEquals($db_lang_4->id, $record_1->findLang('en_us', 'name', 'entire')->id);
            $this->assertEquals($db_lang_4->id, $record_1->findLangByKey('name', 'entire')->id);
            $this->assertEquals($db_lang_2->id, $record_1->findLangByKey('description', 'entire')->id);

        // Get lang's histories of record
            // When
            $histories_1 = $record_1->getHistories('en_us', 'name');
            $record_2 = Stock::find($db_morph_2->id);
            $histories_2 = $record_2->getHistories('en_us', 'name');
            // Then
            $this->assertCount(1, $histories_1);
            $this->assertCount(0, $histories_2);
    }
}
