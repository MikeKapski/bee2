<?php

namespace Tests\Feature;

use Database\Seeders\ChanganA06Seeder;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ChanganA06Test extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config()->set('database.default', 'sqlite');
        config()->set('database.connections.sqlite.database', ':memory:');
        config()->set('app.key', 'base64:'.base64_encode(str_repeat('a', 32)));
        config()->set('session.driver', 'array');
        DB::purge('sqlite');

        Schema::create('er_pages', function (Blueprint $table): void {
            $table->increments('ID');
            $table->string('Name');
            $table->string('URL');
            $table->integer('ParentID');
        });
        Schema::create('er_carbrands', function (Blueprint $table): void {
            $table->increments('ID');
            $table->integer('Orders');
            $table->string('BrandName');
            $table->string('BrandLogo');
            $table->integer('BrandPageID');
        });
        Schema::create('er_cars', function (Blueprint $table): void {
            $table->increments('ID');
            $table->integer('Orders');
            $table->integer('CarType');
            $table->integer('CarBrandID');
            $table->string('Name');
            $table->string('Slug');
            $table->integer('PageID');
            $table->string('PageUrl');
            $table->integer('ParentID');
            $table->integer('Price_1');
            $table->integer('Price_2');
            $table->integer('Price_3');
            $table->integer('Price_4');
            $table->text('CarTextShort');
            $table->text('CarText');
        });
        Schema::create('er_photoscars', function (Blueprint $table): void {
            $table->increments('ID');
            $table->integer('CarID');
            $table->integer('CategoryID');
            $table->string('ImageName');
            $table->string('SitePachImage');
            $table->string('FullPachImage');
            $table->string('Extention');
        });
        Schema::create('er_carsadvantagecoll', function (Blueprint $table): void {
            $table->increments('ID');
            $table->integer('CarID');
            $table->integer('AdvantageID');
            $table->string('AdvantageValue')->nullable();
        });
        Schema::create('er_carsadvantage', function (Blueprint $table): void {
            $table->increments('ID');
            $table->string('Name');
            $table->integer('GroupID');
            $table->integer('Orders');
        });
        Schema::create('er_cartypes_car_collocation', function (Blueprint $table): void {
            $table->increments('ID');
            $table->integer('CarID');
            $table->integer('CarType');
        });

        DB::table('er_pages')->insert([
            ['ID' => 38, 'Name' => 'Автомобили', 'URL' => '/park-avto', 'ParentID' => 1],
            ['ID' => 46, 'Name' => 'Марки', 'URL' => '/park-brands', 'ParentID' => 1],
        ]);
    }

    public function test_it_seeds_the_car_and_prices_each_rental_period(): void
    {
        $this->seed(ChanganA06Seeder::class);
        $this->seed(ChanganA06Seeder::class);

        $this->assertDatabaseCount('er_cars', 1);
        $this->assertDatabaseHas('er_carbrands', ['BrandName' => 'Changan', 'BrandPageID' => 10001]);
        $this->assertDatabaseHas('er_photoscars', [
            'CarID' => 10002,
            'SitePachImage' => '/img/cars/changan-a06r/main-cutout.png',
        ]);
        $this->assertDatabaseCount('er_carsadvantagecoll', 13);
        $this->assertDatabaseHas('er_carsadvantagecoll', [
            'CarID' => 10002,
            'AdvantageValue' => '163 л.с.',
        ]);
        $this->get('/park-avto/changan-a06r')
            ->assertOk()
            ->assertSee('4885 мм')
            ->assertSee('163 л.с.')
            ->assertSee('Салон и практичность')
            ->assertSee('Батарея и запас хода')
            ->assertSee('/img/cars/changan-a06r/main-cutout.png')
            ->assertSee('/img/cars/changan-a06r/interior-front.jpg')
            ->assertSee('/img/cars/changan-a06r/interior-seats.jpg');

        foreach ([4 => 13000, 5 => 11700, 9 => 11700, 10 => 10400, 29 => 10400, 30 => 7800, 40 => 7800] as $days => $price) {
            $response = $this->post('/ajaxworker/', [
                'action' => 'CalculatePriceCar',
                'CarID' => 10002,
                'DateStartDate' => '2026-12-01',
                'DateStartEnd' => date('Y-m-d', strtotime('2026-12-01 +'.$days.' days')),
            ])->assertOk();

            $this->assertSame($price, $response->json('PriceDay'));
        }
    }
}
