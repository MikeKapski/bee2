<?php

namespace Tests\Feature;

use App\Services\Cars\Cars;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class LegacyCarPagesTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config()->set('database.default', 'sqlite');
        config()->set('database.connections.sqlite.database', ':memory:');
        config()->set('app.key', 'base64:'.base64_encode(str_repeat('a', 32)));
        config()->set('session.driver', 'array');
        DB::purge('sqlite');

        Schema::create('er_cars', function (Blueprint $table) {
            $table->increments('ID');
            $table->string('Slug')->nullable();
            $table->string('PageUrl');
            $table->integer('PageID')->nullable();
            $table->integer('CarType');
            $table->string('Name');
            $table->integer('Price_1')->default(0);
            $table->integer('Price_2')->default(0);
            $table->integer('Price_3')->default(0);
            $table->integer('Price_4')->default(0);
            $table->text('CarText')->nullable();
            $table->text('CarTextShort')->nullable();
        });
        Schema::create('er_cartypes_car_collocation', function (Blueprint $table) {
            $table->increments('ID');
            $table->integer('CarID');
            $table->integer('CarType');
        });
        Schema::create('er_photoscars', function (Blueprint $table) {
            $table->increments('ID');
            $table->integer('CarID');
            $table->integer('CategoryID');
            $table->string('SitePachImage');
        });
        Schema::create('er_carsadvantagecoll', function (Blueprint $table) {
            $table->increments('ID');
            $table->integer('CarID');
            $table->integer('AdvantageID');
        });
        Schema::create('er_carsadvantage', function (Blueprint $table) {
            $table->increments('ID');
            $table->string('Name');
            $table->integer('GroupID');
            $table->integer('Orders');
        });
    }

    public function test_car_link_still_resolves_when_slug_is_missing(): void
    {
        DB::table('er_cars')->insert([
            'ID' => 1,
            'Slug' => null,
            'PageUrl' => '/park-avto/haval-jolion',
            'PageID' => 43,
            'CarType' => 1,
            'Name' => 'Haval Jolion',
        ]);

        $cars = new Cars();
        $this->assertSame(1, $cars->ReturnCarIDBYSlug('haval-jolion'));
        $this->assertSame(43, $cars->ReturnPageIDBYSlug('haval-jolion'));
    }

    public function test_similar_cars_skip_deleted_car_references(): void
    {
        DB::table('er_cars')->insert([
            ['ID' => 1, 'Slug' => 'first', 'PageUrl' => '/park-avto/first', 'CarType' => 1, 'Name' => 'First'],
            ['ID' => 2, 'Slug' => 'second', 'PageUrl' => '/park-avto/second', 'CarType' => 1, 'Name' => 'Second'],
        ]);
        DB::table('er_cartypes_car_collocation')->insert([
            ['CarID' => 1, 'CarType' => 7],
            ['CarID' => 2, 'CarType' => 7],
            ['CarID' => 999, 'CarType' => 7],
        ]);

        $cars = new Cars();
        $similar = $cars->ReturnSimilar(1);

        $this->assertCount(1, $similar);
        $this->assertSame(2, $similar[0]['ID']);
        $this->assertSame(2, $cars->ReturnSimilarCarsByArray([1])[0]['ID']);
        $this->assertSame([], $cars->ReturnSimilar(123));
    }

    public function test_unknown_car_returns_not_found_instead_of_server_error(): void
    {
        $this->get('/park-avto/missing-car')->assertNotFound();
    }

    public function test_car_ignores_deleted_advantage_references(): void
    {
        DB::table('er_cars')->insert([
            'ID' => 1,
            'Slug' => 'first',
            'PageUrl' => '/park-avto/first',
            'CarType' => 1,
            'Name' => 'First',
        ]);
        DB::table('er_carsadvantage')->insert([
            'ID' => 2,
            'Name' => 'Valid advantage',
            'GroupID' => 1,
            'Orders' => 1,
        ]);
        DB::table('er_carsadvantagecoll')->insert([
            ['CarID' => 1, 'AdvantageID' => 2],
            ['CarID' => 1, 'AdvantageID' => 999],
        ]);

        $advantages = (new Cars())->ReturnCar(1)['CarAdvantageSite'];

        $this->assertCount(1, $advantages);
        $this->assertSame('Valid advantage', $advantages->first()->car_advantage->Name);
    }
}
