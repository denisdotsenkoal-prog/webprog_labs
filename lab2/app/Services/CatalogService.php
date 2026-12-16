<?php

namespace App\Services;

use Faker\Factory;
use Illuminate\Support\Str;

class CatalogService
{
    private const COUNT = 12;

    /** @var array<int, array<string, mixed>>|null */
    private ?array $items = null;

    /** Перші рекомендовані оголошення. */
    public function featured(int $limit = 3): array
    {
        $featured = array_filter($this->all(), fn (array $item) => $item['featured']);

        return array_slice(array_values($featured), 0, $limit);
    }

    /** Весь каталог (рівно 12 оголошень). */
    public function all(): array
    {
        return $this->items ??= $this->generate();
    }

    public function findBySlug(string $slug): ?array
    {
        foreach ($this->all() as $item) {
            if ($item['slug'] === $slug) {
                return $item;
            }
        }

        return null;
    }

    public function profile(): array
    {
        return config('catalog.variants.'.config('catalog.variant'));
    }

    private function generate(): array
    {
        $profile = $this->profile();

        $faker = Factory::create('uk_UA');
        $faker->seed((int) $profile['seed']);

        $items = [];
        $usedSlugs = [];

        for ($i = 1; $i <= self::COUNT; $i++) {
            $type = $faker->randomElement($profile['types']);
            $operation = $faker->randomElement($profile['operations']);
            $city = $faker->randomElement($profile['cities']);
            $street = $faker->streetName();
            $rooms = $faker->numberBetween(1, 5);
            $area = $faker->numberBetween(32, 220);
            $floor = $faker->numberBetween(1, 16);
            $year = $faker->numberBetween(1975, 2024);
            $condition = $faker->randomElement($profile['conditions']);

            $isSale = $operation === 'Продаж';
            $price = $isSale
                ? $faker->numberBetween(30, 280) * 1000
                : $faker->numberBetween(8, 60) * 1000;

            $title = sprintf('%s, %d м², %s', $type, $area, $city);
            $slug = $base = Str::slug($title.' '.$street, '-', 'uk');
            if (isset($usedSlugs[$slug])) {
                $slug = $base.'-'.$i;
            }
            $usedSlugs[$slug] = true;

            $items[] = [
                'id' => $i,
                'slug' => $slug,
                'title' => $title,
                'category' => $type,
                'operation' => $operation,
                'price' => $price,
                'currency' => $isSale ? 'USD' : 'грн/міс.',
                'short_description' => sprintf('%s, вул. %s. %d кімн., %s.', $city, $street, $rooms, Str::lower($condition)),
                'description' => $faker->realText(420),
                'image' => 'images/property-'.((($i - 1) % 6) + 1).'.svg',
                'contact_name' => $faker->name(),
                'contact_phone' => $faker->phoneNumber(),
                'contact_email' => $faker->safeEmail(),
                'status' => $faker->randomElement(['Актуально', 'Актуально', 'Резерв']),
                'published_at' => '2026-'.sprintf('%02d', $faker->numberBetween(1, 11)).'-'.sprintf('%02d', $faker->numberBetween(1, 28)),
                'featured' => in_array($i, [2, 5, 9], true),
                'attributes' => [
                    'Площа' => $area.' м²',
                    'Кімнат' => $rooms,
                    'Поверх' => $floor,
                    'Рік побудови' => $year,
                    'Стан' => $condition,
                    'Адреса' => $city.', вул. '.$street,
                ],
            ];
        }

        return $items;
    }
}
