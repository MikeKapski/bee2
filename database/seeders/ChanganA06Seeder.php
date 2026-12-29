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
                'CarTextShort' => '<p>Пятиместный гибридный лифтбек с задним приводом и электромотором мощностью 163 л.с.</p>',
                'CarText' => '<h2>Changan A06R: комфортный гибридный лифтбек</h2><p>Changan A06R сочетает тихий электрический ход с возможностью продолжить поездку, когда заряд батареи заканчивается. Задние колёса приводит электромотор мощностью 163 л.с.; бензиновый двигатель объёмом 1,5 л служит генератором и не связан с колёсами напрямую.</p><h3>Салон и практичность</h3><p>В автомобиле пять мест. Светлый салон, отдельный экран приборов и большой центральный дисплей видны на фотографиях ниже. Кузов лифтбек удобен для размещения багажа: задняя дверь поднимается вместе со стеклом. Длина автомобиля — 4885 мм, ширина — 1916 мм, высота — 1496 мм.</p><h3>Электротяга и запас хода</h3><p>Ёмкость батареи — 28,39 кВт·ч. Заявленный запас хода на электротяге составляет 240 км по циклу CLTC, а суммарный запас хода — до 2120 км по тому же циклу. Объём топливного бака — 60 л. Фактический пробег зависит от погоды, скорости и условий поездки.</p><p>Разгон до 100 км/ч занимает около 9,5 секунды. A06R подойдёт и для поездок по Москве, и для маршрутов за город: в повседневной езде можно использовать электротягу, а генератор помогает продолжить путь без зарядной остановки.</p>',
            ]);

            DB::table('er_photoscars')->updateOrInsert(
                ['CarID' => 10002, 'CategoryID' => 1],
                [
                    'ImageName' => 'Changan A06R',
                    'SitePachImage' => '/img/cars/changan-a06r/main-cutout.png',
                    'FullPachImage' => '/img/cars/changan-a06r/main-cutout.png',
                    'Extention' => 'png',
                ],
            );

            foreach ([
                [10011, 6, 'Кузов', 'Лифтбек'],
                [10012, 6, 'Мест', '5'],
                [10013, 6, 'Привод', 'Задний'],
                [10014, 5, 'Длина', '4885 мм'],
                [10015, 5, 'Ширина', '1916 мм'],
                [10016, 5, 'Высота', '1496 мм'],
                [10017, 4, 'Батарея', '28,39 кВт·ч'],
                [10018, 4, 'Запас хода на электротяге', '240 км (CLTC)'],
                [10019, 4, 'Топливный бак', '60 л'],
                [10020, 1, 'Силовая установка', 'Последовательный гибрид'],
                [10021, 1, 'Мощность электромотора', '163 л.с.'],
                [10022, 1, 'Бензиновый двигатель', '1,5 л (генератор)'],
                [10023, 1, 'Разгон до 100 км/ч', '9,5 с'],
            ] as [$id, $group, $name, $value]) {
                $advantageId = DB::table('er_carsadvantage')
                    ->where('GroupID', $group)
                    ->where('Name', $name)
                    ->value('ID');

                if ($advantageId === null) {
                    $occupied = DB::table('er_carsadvantage')->where('ID', $id)->exists();
                    if ($occupied) {
                        throw new RuntimeException("Характеристика #{$id} уже занята другим объектом.");
                    }

                    DB::table('er_carsadvantage')->insert([
                        'ID' => $id,
                        'GroupID' => $group,
                        'Name' => $name,
                        'Orders' => $id,
                    ]);
                    $advantageId = $id;
                }

                DB::table('er_carsadvantagecoll')->updateOrInsert(
                    ['CarID' => 10002, 'AdvantageID' => $advantageId],
                    ['AdvantageValue' => $value],
                );
            }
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
