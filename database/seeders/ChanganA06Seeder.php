<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;

class ChanganA06Seeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $brandParent = DB::table('er_pages')->whereIn('URL', ['/park-brands', '/park-brands/'])->value('ID');
            $carParent = DB::table('er_pages')->where('URL', '/park-avto')->value('ID');

            if ($brandParent === null || $carParent === null) {
                throw new RuntimeException('Не найдены страницы /park-brands или /park-avto.');
            }

            $this->savePage(10001, '/park-brands/changan', 'Changan', (int) $brandParent);
            $this->savePage(10002, '/park-avto/changan-a06r', 'Changan A06R', (int) $carParent);

            $this->saveRow('er_carbrands', 10001, [
                'Orders' => 100,
                'BrandName' => 'Changan',
                'BrandLogo' => 'https://upload.wikimedia.org/wikipedia/commons/0/00/Changan_icon.svg',
                'BrandPageID' => 10001,
            ]);

            $this->saveRow('er_cars', 10002, [
                'Orders' => 100,
                'CarType' => 1,
                'CarBrandID' => 10001,
                'Name' => 'Changan A06R',
                'Slug' => 'changan-a06r',
                'PageID' => 10002,
                'PageUrl' => '/park-avto/changan-a06r',
                'ParentID' => 0,
                'Price_1' => 13000,
                'Price_2' => 11700,
                'Price_3' => 10400,
                'Price_4' => 7800,
                'CarTextShort' => '<p>Пятиместный заднеприводный лифтбек с последовательной гибридной силовой установкой. Электромотор мощностью 163 л.с. приводит задние колёса; двигатель 1,5 л работает как генератор.</p>',
                'CarText' => '<p>Changan A06R сочетает тихий ход электромобиля и свободу дальних поездок. Батарея 28,39 кВт·ч обеспечивает заявленные 240 км на электротяге по циклу CLTC (около 180 км по WLTP). Топливный бак — 60 л; суммарный запас хода до 2120 км указан по циклу CLTC.</p><p>Габариты: 4885 × 1916 × 1496 мм. Пять мест, просторный салон и большой багажник. Разгон до 100 км/ч — около 9,5 с.</p>',
            ]);

            DB::table('er_photoscars')->updateOrInsert(
                ['CarID' => 10002, 'CategoryID' => 1],
                [
                    'ImageName' => 'Changan A06R',
                    'SitePachImage' => '/img/cars/changan-a06r/exterior-front.jpg',
                    'FullPachImage' => '/img/cars/changan-a06r/exterior-front.jpg',
                    'Extention' => 'jpg',
                ],
            );
        });
    }

    private function savePage(int $id, string $url, string $name, int $parentId): void
    {
        $this->saveRow('er_pages', $id, [
            'Name' => $name,
            'URL' => $url,
            'ParentID' => $parentId,
        ]);
    }

    /** @param array<string, int|string> $values */
    private function saveRow(string $table, int $id, array $values): void
    {
        $otherUrl = DB::table($table)->where('ID', $id)->value(
            $table === 'er_pages' ? 'URL' : ($table === 'er_carbrands' ? 'BrandName' : 'PageUrl'),
        );
        $expected = $table === 'er_pages' ? $values['URL'] : ($table === 'er_carbrands' ? $values['BrandName'] : $values['PageUrl']);

        if ($otherUrl !== null && $otherUrl !== $expected) {
            throw new RuntimeException("Запись {$table} #{$id} уже занята другим объектом.");
        }

        $columns = array_flip(Schema::getColumnListing($table));
        DB::table($table)->updateOrInsert(
            ['ID' => $id],
            array_intersect_key($values, $columns),
        );
    }
}
