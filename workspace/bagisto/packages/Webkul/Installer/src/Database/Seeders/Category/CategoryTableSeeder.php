<?php

namespace Webkul\Installer\Database\Seeders\Category;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Http\File;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/*
 * Category table seeder.
 *
 * Command: php artisan db:seed --class=Webkul\\Category\\Database\\Seeders\\CategoryTableSeeder
 */
class CategoryTableSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @param  array  $parameters
     * @return void
     */
    public function run($parameters = [])
    {
        DB::table('categories')->delete();

        DB::table('category_translations')->delete();

        $now = Carbon::now();

        $defaultLocale = $parameters['default_locale'] ?? config('app.locale');

        DB::table('categories')->insert([
            [
                'id'          => 1,
                'position'    => 1,
                'logo_path'   => null,
                'status'      => 1,
                '_lft'        => 1,
                '_rgt'        => 18,
                'parent_id'   => null,
                'banner_path' => null,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
        ]);

        $locales = $parameters['allowed_locales'] ?? [$defaultLocale];

        foreach ($locales as $locale) {
            DB::table('category_translations')->insert([
                [
                    'name'             => trans('installer::app.seeders.category.categories.name', [], $locale),
                    'slug'             => 'root',
                    'description'      => trans('installer::app.seeders.category.categories.description', [], $locale),
                    'meta_title'       => '',
                    'meta_description' => '',
                    'meta_keywords'    => '',
                    'category_id'      => '1',
                    'locale'           => $locale,
                ],
            ]);
        }
    }

    /**
     * Base path for category images.
     */
    const CATEGORY_IMAGE_PATH = 'packages/Webkul/Installer/src/Resources/assets/images/seeders/categories/';

    /**
     * Create Sample Categories.
     *
     * @return void
     */
    public function sampleCategories(array $parameters = [])
    {
        $defaultLocale = $parameters['default_locale'] ?? config('app.locale');

        $now = Carbon::now();

        $locales = $parameters['allowed_locales'] ?? [$defaultLocale];

        $categoryIds = [2, 3, 4, 5, 6, 7, 8, 9];
        DB::table('product_categories')->whereIn('category_id', $categoryIds)->delete();
        DB::table('category_filterable_attributes')->whereIn('category_id', $categoryIds)->delete();
        DB::table('category_translations')->whereIn('category_id', $categoryIds)->delete();
        DB::table('url_rewrites')->where('entity_type', 'category')->where('request_path', '!=', 'root')->delete();
        DB::table('categories')->whereIn('id', $categoryIds)->delete();
        DB::table('categories')->where('id', 1)->update(['_rgt' => 18, 'updated_at' => $now]);

        $logoPath2 = $this->categoryImage('category/2', '2.webp', '2.jpg');
        $logoPath3 = $this->categoryImage('category/3', '3.webp', '3.jpg');
        $logoPath4 = $this->categoryImage('category/4', '4.webp', '4.jpg');
        $logoPath5 = $this->categoryImage('category/5', '5.webp', '5.jpg');
        $logoPath6 = $this->categoryImage('category/6', '6.webp', '6.jpg');
        $logoPath7 = $this->categoryImage('category/7', '7.webp', '7.jpg');
        $logoPath8 = $this->categoryImage('category/8', '8.webp', '8.jpg');
        $logoPath9 = $this->categoryImage('category/9', '9.webp', '9.jpg');

        $categories = [
            ['id' => 2, '_lft' => 2, '_rgt' => 3, 'logo_path' => $logoPath2],
            ['id' => 3, '_lft' => 4, '_rgt' => 5, 'logo_path' => $logoPath3],
            ['id' => 4, '_lft' => 6, '_rgt' => 7, 'logo_path' => $logoPath4],
            ['id' => 5, '_lft' => 8, '_rgt' => 9, 'logo_path' => $logoPath5],
            ['id' => 6, '_lft' => 10, '_rgt' => 11, 'logo_path' => $logoPath6],
            ['id' => 7, '_lft' => 12, '_rgt' => 13, 'logo_path' => $logoPath7],
            ['id' => 8, '_lft' => 14, '_rgt' => 15, 'logo_path' => $logoPath8],
            ['id' => 9, '_lft' => 16, '_rgt' => 17, 'logo_path' => $logoPath9],
        ];

        foreach ($categories as $cat) {
            DB::table('categories')->insert([
                [
                    'id'            => $cat['id'],
                    'position'      => 1,
                    'logo_path'     => $cat['logo_path'],
                    'status'        => 1,
                    'display_mode'  => 'products_and_description',
                    '_lft'          => $cat['_lft'],
                    '_rgt'          => $cat['_rgt'],
                    'parent_id'     => 1,
                    'additional'    => null,
                    'banner_path'   => null,
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ],
            ]);
        }

        foreach ($locales as $locale) {
            $translations = [];
            $rewrites = [];
            for ($id = 2; $id <= 9; $id++) {
                $slug = trans('installer::app.seeders.sample-categories.category-translation.'.$id.'.slug', [], $locale);
                $translations[] = [
                    'category_id'      => $id,
                    'name'             => trans('installer::app.seeders.sample-categories.category-translation.'.$id.'.name', [], $locale),
                    'slug'             => $slug,
                    'url_path'         => $slug,
                    'description'      => trans('installer::app.seeders.sample-categories.category-translation.'.$id.'.description', [], $locale),
                    'meta_title'       => trans('installer::app.seeders.sample-categories.category-translation.'.$id.'.meta-title', [], $locale),
                    'meta_description' => trans('installer::app.seeders.sample-categories.category-translation.'.$id.'.meta-description', [], $locale),
                    'meta_keywords'    => trans('installer::app.seeders.sample-categories.category-translation.'.$id.'.meta-keywords', [], $locale),
                    'locale_id'        => null,
                    'locale'           => $locale,
                ];
                $rewrites[] = ['entity_type' => 'category', 'request_path' => $slug, 'target_path' => $slug, 'redirect_type' => 301, 'locale' => $locale];
            }
            DB::table('category_translations')->insert($translations);
            foreach ($rewrites as $r) {
                if (! DB::table('url_rewrites')->where('entity_type', 'category')->where('request_path', $r['request_path'])->where('locale', $locale)->exists()) {
                    DB::table('url_rewrites')->insert(array_merge($r, ['created_at' => $now, 'updated_at' => $now]));
                }
            }
        }

        $filterable = [];
        foreach ([2, 3, 4, 5, 6, 7, 8, 9] as $categoryId) {
            foreach ([11, 23, 24, 25] as $attributeId) {
                $filterable[] = ['category_id' => $categoryId, 'attribute_id' => $attributeId];
            }
        }
        DB::table('category_filterable_attributes')->insert($filterable);
    }

    /**
     * Copy category image from seeder assets to storage.
     *
     * @param  string  $targetPath
     * @param  string  $file
     * @param  string|null  $fallback
     * @return string|null
     */
    protected function categoryImage(string $targetPath, string $file, ?string $fallback = null): ?string
    {
        $path = base_path(self::CATEGORY_IMAGE_PATH.$file);
        if (! file_exists($path) && $fallback) {
            $path = base_path(self::CATEGORY_IMAGE_PATH.$fallback);
        }
        if (! file_exists($path)) {
            return null;
        }

        return Storage::putFile($targetPath, new File($path));
    }
}
