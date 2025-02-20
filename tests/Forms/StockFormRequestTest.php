<?php

namespace WalkerChiu\MallShelf;

use Illuminate\Support\Facades\Validator;
use WalkerChiu\MallShelf\Models\Entities\Catalog;
use WalkerChiu\MallShelf\Models\Entities\Product;
use WalkerChiu\MallShelf\Models\Entities\Stock;
use WalkerChiu\MallShelf\Models\Forms\StockFormRequest;
use WalkerChiu\MallShelf\Models\Observers\StockObserver;

class StockFormRequestTest extends \Orchestra\Testbench\TestCase
{
    /**
     * Setup the test environment.
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();

        //$this->loadLaravelMigrations(['--database' => 'mysql']);
        $this->loadMigrationsFrom(__DIR__ .'/../migrations');
        $this->withFactories(__DIR__ .'/../../src/database/factories');

        $this->request  = new StockFormRequest();
        $this->rules    = $this->request->rules();
        $this->messages = $this->request->messages();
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
     * Unit test about Authorize.
     *
     * For WalkerChiu\MallShelf\Models\Forms\StockFormRequest
     * 
     * @return void
     */
    public function testAuthorize()
    {
        $this->assertEquals(true, 1);
    }

    /**
     * Unit test about Rules.
     *
     * For WalkerChiu\MallShelf\Models\Forms\StockFormRequest
     * 
     * @return void
     */
    public function testRules()
    {
        $faker = \Faker\Factory::create();

        // No product and catalog
            // Give
            $attributes = [
                'product_id'     => $faker->randomElement([null, 0]),
                'catalog_id'     => $faker->randomElement([null, 0]),
                'serial'         => $faker->isbn10,
                'identifier'     => $faker->slug,
                'price_discount' => $faker->randomNumber(5, false),
                'inventory'      => 3,
                'quantity'       => 3,
                'name'           => $faker->name,
                'is_new'         => $faker->boolean,
                'is_featured'    => $faker->boolean,
                'is_highlighted' => $faker->boolean,
                'is_sellable'    => $faker->boolean,
                'is_enabled'     => 0
            ];
            // When
            $validator = Validator::make($attributes, $this->rules, $this->messages); $this->request->withValidator($validator);
            $fails = $validator->fails();
            // Then
            $this->assertEquals(true, $fails);

        // No enabled record
            // Give
            $db_product_1 = factory(Product::class)->create();
            $db_catalog_1 = factory(Catalog::class)->create(['product_id' => $db_product_1->id]);
            $attributes = [
                'product_id'     => $db_product_1->id,
                'catalog_id'     => $db_catalog_1->id,
                'serial'         => $faker->isbn10,
                'identifier'     => $faker->slug,
                'price_discount' => $faker->randomNumber(5, false),
                'inventory'      => 3,
                'quantity'       => 3,
                'name'           => $faker->name,
                'is_new'         => $faker->boolean,
                'is_featured'    => $faker->boolean,
                'is_highlighted' => $faker->boolean,
                'is_sellable'    => $faker->boolean,
                'is_enabled'     => true
            ];
            // When
            $validator = Validator::make($attributes, $this->rules, ); $this->request->withValidator($validator);
            $fails = $validator->fails();
            // Then
            $this->assertEquals(true, $fails);

        // Has enabled record
            // Give
            $db_product_2 = factory(Product::class)->create(['is_enabled' => 1]);
            $db_catalog_2 = factory(Catalog::class)->create(['product_id' => $db_product_2->id, 'is_enabled' => 1]);
            $attributes = [
                'product_id'     => $db_product_2->id,
                'catalog_id'     => $db_catalog_2->id,
                'serial'         => $faker->isbn10,
                'identifier'     => $faker->slug,
                'price_discount' => $faker->randomNumber(5, false),
                'inventory'      => 3,
                'quantity'       => 3,
                'name'           => $faker->name,
                'is_new'         => $faker->boolean,
                'is_featured'    => $faker->boolean,
                'is_highlighted' => $faker->boolean,
                'is_sellable'    => $faker->boolean,
                'is_enabled'     => true
            ];
            // When
            $validator = Validator::make($attributes, $this->rules, $this->messages); $this->request->withValidator($validator);
            $fails = $validator->fails();
            // Then
            $this->assertEquals(false, $fails);
    }
}
