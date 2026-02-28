<?php

namespace Webkul\Installer\Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Http\File;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Webkul\Installer\Database\Seeders\Category\CategoryTableSeeder;

class ProductTableSeeder extends Seeder
{
    /**
     * Attribute Type Fields.
     *
     * @var array
     */
    public $attributeTypeFields = [
        'text'        => 'text_value',
        'textarea'    => 'text_value',
        'price'       => 'float_value',
        'boolean'     => 'boolean_value',
        'select'      => 'integer_value',
        'multiselect' => 'text_value',
        'datetime'    => 'datetime_value',
        'date'        => 'date_value',
        'file'        => 'text_value',
        'image'       => 'text_value',
        'checkbox'    => 'text_value',
    ];

    /**
     * Base path for the images.
     */
    const BASE_PATH = 'packages/Webkul/Installer/src/Resources/assets/images/seeders/products/';

    /**
     * List of 30 simple products: id, category_id, price (RUB), sku, url_key.
     *
     * @return array<int, array{id: int, category_id: int, price: int, sku: string, url_key: string}>
     */
    protected function getProductList(): array
    {
        return [
            1  => ['id' => 1,  'category_id' => 2, 'price' => 2990,  'sku' => 'SP-001',  'url_key' => 'buket-miks-15-roz'],
            2  => ['id' => 2,  'category_id' => 2, 'price' => 2998,  'sku' => 'SP-002',  'url_key' => 'buket-garmoniya'],
            3  => ['id' => 3,  'category_id' => 2, 'price' => 5136,  'sku' => 'SP-003',  'url_key' => 'buket-hit-sezona-21-tyulpan'],
            4  => ['id' => 4,  'category_id' => 2, 'price' => 3990,  'sku' => 'SP-004',  'url_key' => 'buket-poceluj'],
            5  => ['id' => 5,  'category_id' => 2, 'price' => 23680, 'sku' => 'SP-005',  'url_key' => 'buket-101-roza-aloe-plamya'],
            6  => ['id' => 6,  'category_id' => 2, 'price' => 3900,  'sku' => 'SP-006',  'url_key' => 'buket-oblako-nezhnosti'],
            7  => ['id' => 7,  'category_id' => 2, 'price' => 3780,  'sku' => 'SP-007',  'url_key' => 'buket-speshi'],
            8  => ['id' => 8,  'category_id' => 2, 'price' => 3500,  'sku' => 'SP-008',  'url_key' => 'buket-cvetochnaya-peremenka'],
            9  => ['id' => 9,  'category_id' => 2, 'price' => 4200,  'sku' => 'SP-009',  'url_key' => 'buket-romantika'],
            10 => ['id' => 10, 'category_id' => 2, 'price' => 4500,  'sku' => 'SP-010',  'url_key' => 'buket-vesna'],
            11 => ['id' => 11, 'category_id' => 3, 'price' => 4990,  'sku' => 'SP-011',  'url_key' => 'shlyapnaya-korobka-ledi'],
            12 => ['id' => 12, 'category_id' => 3, 'price' => 5200,  'sku' => 'SP-012',  'url_key' => 'shlyapnaya-korobka-rozy'],
            13 => ['id' => 13, 'category_id' => 3, 'price' => 4800,  'sku' => 'SP-013',  'url_key' => 'shlyapnaya-korobka-tyulpany'],
            14 => ['id' => 14, 'category_id' => 3, 'price' => 5500,  'sku' => 'SP-014',  'url_key' => 'shlyapnaya-korobka-premium'],
            15 => ['id' => 15, 'category_id' => 4, 'price' => 5500,  'sku' => 'SP-015',  'url_key' => 'korzina-romashka'],
            16 => ['id' => 16, 'category_id' => 4, 'price' => 6000,  'sku' => 'SP-016',  'url_key' => 'korzina-rozy'],
            17 => ['id' => 17, 'category_id' => 4, 'price' => 6500,  'sku' => 'SP-017',  'url_key' => 'korzina-miks'],
            18 => ['id' => 18, 'category_id' => 5, 'price' => 7000,  'sku' => 'SP-018',  'url_key' => 'buket-zhizel'],
            19 => ['id' => 19, 'category_id' => 5, 'price' => 7500,  'sku' => 'SP-019',  'url_key' => 'florarium-sinee-more'],
            20 => ['id' => 20, 'category_id' => 5, 'price' => 8000,  'sku' => 'SP-020',  'url_key' => 'kompoziciya-magiya'],
            21 => ['id' => 21, 'category_id' => 6, 'price' => 1200,  'sku' => 'SP-021',  'url_key' => 'sukkulent-v-gorshke'],
            22 => ['id' => 22, 'category_id' => 6, 'price' => 1500,  'sku' => 'SP-022',  'url_key' => 'orhideya-v-gorshke'],
            23 => ['id' => 23, 'category_id' => 6, 'price' => 1800,  'sku' => 'SP-023',  'url_key' => 'komnatnoe-rastenie-kashpo'],
            24 => ['id' => 24, 'category_id' => 7, 'price' => 3500,  'sku' => 'SP-024',  'url_key' => 'cvety-i-sladosti-monblan'],
            25 => ['id' => 25, 'category_id' => 7, 'price' => 3800,  'sku' => 'SP-025',  'url_key' => 'cvety-i-shokolad'],
            26 => ['id' => 26, 'category_id' => 7, 'price' => 4200,  'sku' => 'SP-026',  'url_key' => 'buket-s-makaronami'],
            27 => ['id' => 27, 'category_id' => 8, 'price' => 2800,  'sku' => 'SP-027',  'url_key' => 'buket-sukhotsvety-nezhnost'],
            28 => ['id' => 28, 'category_id' => 8, 'price' => 3200,  'sku' => 'SP-028',  'url_key' => 'kompoziciya-sukhotsvety'],
            29 => ['id' => 29, 'category_id' => 8, 'price' => 3500,  'sku' => 'SP-029',  'url_key' => 'korobka-sukhotsvety'],
            30 => ['id' => 30, 'category_id' => 9, 'price' => 500,   'sku' => 'SP-030',  'url_key' => 'otkrytka-pozdravitelnaya'],
        ];
    }

    /**
     * Seed the application's database.
     *
     * @param  array  $parameters
     * @return void
     */
    public function run($parameters = [])
    {
        DB::table('product_flat')->delete();
        DB::table('product_channels')->delete();
        DB::table('product_attribute_values')->where('product_id', '>', 0)->delete();
        DB::table('product_categories')->delete();
        DB::table('product_images')->delete();
        DB::table('product_inventories')->delete();
        DB::table('product_inventory_indices')->delete();
        DB::table('product_price_indices')->delete();
        DB::table('products')->delete();
        DB::statement('ALTER TABLE products AUTO_INCREMENT = 1');

        $defaultLocale = $parameters['default_locale'] ?? config('app.locale');

        $now = Carbon::now();

        $locales = $parameters['allowed_locales'] ?? [$defaultLocale];

        $localeProductsData = $this->prepareProductsData($locales);

        $products = Arr::map($localeProductsData[$defaultLocale], function ($row) {
            return Arr::only($row, ['parent_id', 'sku', 'type', 'attribute_family_id', 'created_at', 'updated_at']);
        });

        // Category seeder.
        $seeder = new CategoryTableSeeder;

        $seeder->sampleCategories($parameters);

        DB::table('products')->insert($products);

        $createdProducts = DB::table('products')->get();

        $attributes = DB::table('attributes')->get();

        $productsAttributeValues = [];

        $attributeValues = [];

        foreach ($localeProductsData as $locale => $productsData) {
            $productsFlatData = Arr::map($localeProductsData[$locale], function ($row) {
                return Arr::except($row, ['color', 'size', 'parent_id']);
            });

            DB::table('product_flat')->insert($productsFlatData);

            $skipAttributes = ['product_id', 'parent_id', 'type', 'attribute_family_id', 'locale', 'channel', 'created_at', 'updated_at'];

            $localeSpecificAttributes = ['name', 'url_key', 'short_description', 'description', 'meta_title', 'meta_keywords', 'meta_description'];

            foreach ($productsData as $productData) {
                foreach ($productData as $attributeCode => $value) {
                    if (in_array($attributeCode, $skipAttributes)) {
                        continue;
                    }

                    if ($locale !== $defaultLocale && ! in_array($attributeCode, $localeSpecificAttributes)) {
                        continue;
                    }

                    $attribute = $attributes->where('code', $attributeCode)->first();

                    $uniqueId = implode('|', array_filter([
                        $attribute->value_per_channel ? 'default' : null,
                        $attribute->value_per_locale ? $locale : null,
                        $productData['product_id'],
                        $attribute->id,
                    ]));

                    if (array_key_exists($uniqueId, $productsAttributeValues)) {
                        continue;
                    }

                    $attributeTypeValues = array_fill_keys(array_values($this->attributeTypeFields), null);

                    $attributeValues[] = array_merge($attributeTypeValues, [
                        'attribute_id'                               => $attribute->id,
                        'product_id'                                 => $productData['product_id'],
                        $this->attributeTypeFields[$attribute->type] => $value,
                        'channel'                                    => $attribute->value_per_channel ? 'default' : null,
                        'locale'                                     => $attribute->value_per_locale ? $locale : null,
                        'unique_id'                                  => $uniqueId,
                        'json_value'                                 => null,
                    ]);

                }
            }
        }

        DB::table('product_attribute_values')->insert($attributeValues);

        foreach ($createdProducts as $product) {
            $product = (array) $product;

            DB::table('product_channels')->insert([
                'product_id' => $product['id'],
                'channel_id' => 1,
            ]);
        }

        $productList = $this->getProductList();
        $priceIndexId = 1;
        $priceIndices = [];
        foreach ($productList as $item) {
            foreach ([1, 2, 3] as $customerGroupId) {
                $priceIndices[] = [
                    'id'                   => $priceIndexId++,
                    'product_id'           => $item['id'],
                    'customer_group_id'    => $customerGroupId,
                    'channel_id'           => 1,
                    'min_price'            => $item['price'],
                    'regular_min_price'    => $item['price'],
                    'max_price'            => $item['price'],
                    'regular_max_price'    => $item['price'],
                    'created_at'           => $now,
                    'updated_at'           => $now,
                ];
            }
        }
        DB::table('product_price_indices')->insert($priceIndices);

        $inventories = [];
        $inventoryIndices = [];
        foreach ($productList as $i => $item) {
            $inventories[] = [
                'id'                   => $i + 1,
                'product_id'           => $item['id'],
                'vendor_id'            => 0,
                'inventory_source_id'  => 1,
                'qty'                  => 100,
            ];
            $inventoryIndices[] = [
                'id'         => $i + 1,
                'qty'        => 100,
                'product_id' => $item['id'],
                'channel_id' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        DB::table('product_inventories')->insert($inventories);
        DB::table('product_inventory_indices')->insert($inventoryIndices);

        $productCategories = array_map(function ($item) {
            return ['product_id' => $item['id'], 'category_id' => $item['category_id']];
        }, $productList);
        DB::table('product_categories')->insert($productCategories);

        $productImagesData = [];
        $imgId = 1;
        foreach ($productList as $item) {
            $path = $this->productImages('product/'.$item['id'], $item['id'].'.webp');
            if ($path !== null) {
                $productImagesData[] = ['id' => $imgId++, 'path' => $path, 'product_id' => $item['id'], 'position' => 1];
            }
        }

        $productImagesToInsert = array_values(array_filter($productImagesData, function ($row) {
            return $row['path'] !== null;
        }));

        if (! empty($productImagesToInsert)) {
            DB::table('product_images')->insert(array_map(function ($row) {
                return [
                    'id'         => $row['id'],
                    'type'       => 'image',
                    'path'       => $row['path'],
                    'product_id' => $row['product_id'],
                    'position'   => $row['position'],
                ];
            }, $productImagesToInsert));
        }

    }

    /**
     * Retrieve all product data in array format.
     *
     * @return array
     */
    public function prepareProductsData($locales)
    {
        $products = [];
        $now = Carbon::now()->format('Y-m-d H:i:s');
        $productList = $this->getProductList();

        foreach ($locales as $locale) {
            $products[$locale] = [];
            foreach ($productList as $item) {
                $id = $item['id'];
                $products[$locale][] = [
                    'sku'                   => $item['sku'],
                    'type'                  => 'simple',
                    'product_number'        => null,
                    'name'                  => trans('installer::app.seeders.sample-products.product-flat.'.$id.'.name', [], $locale),
                    'short_description'     => trans('installer::app.seeders.sample-products.product-flat.'.$id.'.short-description', [], $locale),
                    'description'           => trans('installer::app.seeders.sample-products.product-flat.'.$id.'.description', [], $locale),
                    'url_key'               => $item['url_key'],
                    'new'                   => $id <= 15 ? 1 : 0,
                    'featured'              => 1,
                    'status'                => 1,
                    'meta_title'            => trans('installer::app.seeders.sample-products.product-flat.'.$id.'.meta-title', [], $locale),
                    'meta_keywords'         => trans('installer::app.seeders.sample-products.product-flat.'.$id.'.meta-keywords', [], $locale),
                    'meta_description'      => trans('installer::app.seeders.sample-products.product-flat.'.$id.'.meta-description', [], $locale),
                    'price'                 => $item['price'],
                    'special_price'         => null,
                    'special_price_from'    => null,
                    'special_price_to'      => null,
                    'weight'                => 1,
                    'created_at'            => $now,
                    'locale'                => $locale,
                    'channel'               => 'default',
                    'attribute_family_id'   => 1,
                    'product_id'            => $id,
                    'updated_at'            => $now,
                    'parent_id'             => null,
                    'visible_individually'  => 1,
                ];
            }
        }

        return $products;
    }

    /**
     * Store image in storage.
     *
     * @return string|null
     */
    public function productImages($targetPath, $file, $default = null)
    {
        if (file_exists(base_path(self::BASE_PATH.$file))) {
            return Storage::putFile($targetPath, new File(base_path(self::BASE_PATH.$file)));
        }

        if (! $default) {
            return;
        }

        if (file_exists(base_path(self::BASE_PATH.$default))) {
            return Storage::putFile($targetPath, new File(base_path(self::BASE_PATH.$default)));
        }
    }
}
