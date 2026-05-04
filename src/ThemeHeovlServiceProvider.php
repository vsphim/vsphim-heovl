<?php

namespace Vsphim\ThemeHeovl;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class ThemeHeovlServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->setupDefaultThemeCustomizer();
    }

    public function boot()
    {
        $this->loadViewsFrom(__DIR__ . '/../resources/views/', 'themes');

        $this->publishes([
            __DIR__ . '/../resources/assets' => public_path('themes/heovl')
        ], 'motchill-assets');
    }

    protected function setupDefaultThemeCustomizer()
    {
        config(['themes' => array_merge(config('themes', []), [
            'heovl' => [
                'name' => 'Heovl',
                'author' => 'vsphim@gmail.com',
                'package_name' => 'vsphim/theme-heovl',
                'publishes' => ['heovl-assets'],
                'preview_image' => '',
                'options' => [
                    [
                        'name' => 'recommendations_limit',
                        'label' => 'Recommended movies limit',
                        'type' => 'number',
                        'value' => 10,
                        'wrapperAttributes' => [
                            'class' => 'form-group col-md-4',
                        ],
                        'tab' => 'List'
                    ],
                    [
                        'name' => 'per_page_limit',
                        'label' => 'Pages limit',
                        'type' => 'number',
                        'value' => 20,
                        'wrapperAttributes' => [
                            'class' => 'form-group col-md-4',
                        ],
                        'tab' => 'List'
                    ],
                    [
                        'name' => 'movie_related_limit',
                        'label' => 'Movies related limit',
                        'type' => 'number',
                        'value' => 10,
                        'wrapperAttributes' => [
                            'class' => 'form-group col-md-4',
                        ],
                        'tab' => 'List'
                    ],
                    [
                        'name' => 'latest',
                        'label' => 'Home Page',
                        'type' => 'code',
                        'hint' => 'display_label|relation|find_by_field|value|limit|show_more_url',
                        'value' => <<<EOT
                        Phim lẻ mới||type|single|8|/danh-sach/phim-le
                        EOT,
                        'attributes' => [
                            'rows' => 5
                        ],
                        'tab' => 'List'
                    ],
                    [
                        'name' => 'hotest',
                        'label' => 'Danh sách hot',
                        'type' => 'code',
                        'hint' => 'Label|relation|find_by_field|value|sort_by_field|sort_algo|limit|show_template (top_text|top_thumb)',
                        'value' => <<<EOT
                        Top phim lẻ||type|single|view_week|desc|10|top_thumb
                        EOT,
                        'attributes' => [
                            'rows' => 5
                        ],
                        'tab' => 'List'
                    ],
                    [
                        'name' => 'additional_css',
                        'label' => 'Additional CSS',
                        'type' => 'code',
                        'value' => "",
                        'tab' => 'Custom CSS'
                    ],
                    [
                        'name' => 'body_attributes',
                        'label' => 'Body attributes',
                        'type' => 'text',
                        'value' => 'class="antialiased text-gray-500 dark:text-gray-400 bg-white dark:bg-gray-900"',
                        'tab' => 'Custom CSS'
                    ],
                    [
                        'name' => 'additional_header_js',
                        'label' => 'Header JS',
                        'type' => 'code',
                        'value' => "",
                        'tab' => 'Custom JS'
                    ],
                    [
                        'name' => 'additional_body_js',
                        'label' => 'Body JS',
                        'type' => 'code',
                        'value' => "",
                        'tab' => 'Custom JS'
                    ],
                    [
                        'name' => 'additional_footer_js',
                        'label' => 'Footer JS',
                        'type' => 'code',
                        'value' => "",
                        'tab' => 'Custom JS'
                    ],
                    [
                        'name' => 'footer',
                        'label' => 'Footer',
                        'type' => 'code',
                        'value' => <<<EOT
                        <footer id="footer" class="footer" aria-labelledby="footer-heading">
                            <div class="footer__container">
                                <div class="pb-8 xl:grid xl:grid-cols-5 xl:gap-8">
                                    <div class="grid grid-cols-2 xl:grid-cols-4 gap-8 xl:col-span-4">
                                        <div>
                                            <a class="footer__menu-heading" href="#!">
                                                Châu Á
                                            </a>
                                            <ul role="list" class="mt-4 space-y-4">
                                                <li>
                                                    <a href="#" class="footer__link" target="_self">
                                                        Sex Nhật Bản
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                        <div>
                                            <a class="footer__menu-heading" href="#!">
                                                Sex Hay
                                            </a>
                                            <ul role="list" class="mt-4 space-y-4">
                                                <li>
                                                    <a href="#" class="footer__link" target="_self">
                                                        Vụng Trộm
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                        <div>
                                            <a class="footer__menu-heading" href="#!">
                                                THỂ LOẠI KHÁC
                                            </a>
                                            <ul role="list" class="mt-4 space-y-4">
                                                <li>
                                                    <a href="#" class="footer__link" target="_self">
                                                        Sex Gái Xinh
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                        <div>
                                            <a class="footer__menu-heading" href="#!">
                                                LIÊN KẾT
                                            </a>
                                            <ul role="list" class="mt-4 space-y-4">
                                                <li>
                                                    <a href="/" class="footer__link" target="_blank">
                                                        Truyen3o.com
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="mt-12 xl:mt-0">
                                        <h3 class="footer__heading">
                                            © 2025 HeoVL
                                        </h3>

                                        <small class="dark:text-gray-400">
                                            LIÊN HỆ QUẢNG CÁO :
                                            <br>
                                            Các bạn nhớ ghé HeoVL thường xuyên để ủng hộ team nhé. Các admin sẽ cập nhật liên tục nhiều phim sex hay nhất để phục vụ anh chị em đồng dâm.
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </footer>
                        EOT,
                        'tab' => 'Custom HTML'
                    ],
                    [
                        'name' => 'ads_header',
                        'label' => 'Ads header',
                        'type' => 'code',
                        'value' => '',
                        'tab' => 'Ads'
                    ],
                    [
                        'name' => 'ads_catfish',
                        'label' => 'Ads catfish',
                        'type' => 'code',
                        'value' => '',
                        'tab' => 'Ads'
                    ]
                ],
            ]
        ])]);
    }
}
