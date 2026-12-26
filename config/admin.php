<?php

use App\Models\Faq;
use App\Models\Plan;
use App\Models\Service;
use App\Models\Step;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\Work;

return [

    /*
    |--------------------------------------------------------------------------
    | Admin resources
    |--------------------------------------------------------------------------
    | Each resource gets list, create, edit and delete screens automatically.
    | Field types: text, textarea, number, bool, select, lines
    */

    'resources' => [
        'services' => [
            'label' => 'خدمات',
            'singular' => 'خدمت',
            'model' => Service::class,
            'title_field' => 'title',
            'order' => 'sort_order',
            'fields' => [
                'number' => ['label' => 'شماره', 'type' => 'text'],
                'title' => ['label' => 'عنوان', 'type' => 'text', 'required' => true],
                'description' => ['label' => 'توضیح', 'type' => 'textarea'],
                'includes' => ['label' => 'موارد شامل (هر خط یک مورد)', 'type' => 'lines'],
                'price' => ['label' => 'قیمت', 'type' => 'text'],
                'duration' => ['label' => 'مدت تحویل', 'type' => 'text'],
                'sort_order' => ['label' => 'ترتیب', 'type' => 'number'],
                'is_active' => ['label' => 'نمایش در سایت', 'type' => 'bool'],
            ],
        ],
        'works' => [
            'label' => 'نمونه‌کارها',
            'singular' => 'نمونه‌کار',
            'model' => Work::class,
            'title_field' => 'title',
            'order' => 'sort_order',
            'fields' => [
                'title' => ['label' => 'عنوان', 'type' => 'text', 'required' => true],
                'brief' => ['label' => 'نوشته‌ی روی کاور', 'type' => 'text'],
                'category_label' => ['label' => 'برچسب دسته روی کاور', 'type' => 'text'],
                'category' => ['label' => 'دسته (برای فیلتر)', 'type' => 'select', 'options' => Work::CATEGORIES],
                'cover' => ['label' => 'رنگ کاور', 'type' => 'select', 'options' => ['c1' => '۱', 'c2' => '۲', 'c3' => '۳', 'c4' => '۴', 'c5' => '۵', 'c6' => '۶']],
                'description' => ['label' => 'توضیح', 'type' => 'textarea'],
                'year' => ['label' => 'سال تحویل', 'type' => 'text'],
                'duration' => ['label' => 'مدت اجرا', 'type' => 'text'],
                'tag' => ['label' => 'برچسب سوم', 'type' => 'text'],
                'sort_order' => ['label' => 'ترتیب', 'type' => 'number'],
                'is_active' => ['label' => 'نمایش در سایت', 'type' => 'bool'],
            ],
        ],
        'steps' => [
            'label' => 'مراحل انجام پروژه',
            'singular' => 'مرحله',
            'model' => Step::class,
            'title_field' => 'title',
            'order' => 'sort_order',
            'fields' => [
                'title' => ['label' => 'عنوان', 'type' => 'text', 'required' => true],
                'when_label' => ['label' => 'زمان', 'type' => 'text'],
                'description' => ['label' => 'توضیح', 'type' => 'textarea'],
                'sort_order' => ['label' => 'ترتیب', 'type' => 'number'],
                'is_active' => ['label' => 'نمایش در سایت', 'type' => 'bool'],
            ],
        ],
        'plans' => [
            'label' => 'تعرفه‌ها',
            'singular' => 'پلن',
            'model' => Plan::class,
            'title_field' => 'title',
            'order' => 'sort_order',
            'fields' => [
                'title' => ['label' => 'عنوان', 'type' => 'text', 'required' => true],
                'description' => ['label' => 'توضیح', 'type' => 'textarea'],
                'price' => ['label' => 'قیمت', 'type' => 'text'],
                'price_unit' => ['label' => 'واحد قیمت', 'type' => 'text'],
                'features' => ['label' => 'امکانات (هر خط یک مورد؛ خطی که با - شروع شود یعنی ندارد)', 'type' => 'lines'],
                'flag' => ['label' => 'برچسب روی پلن', 'type' => 'text'],
                'is_hot' => ['label' => 'پلن پیشنهادی', 'type' => 'bool'],
                'sort_order' => ['label' => 'ترتیب', 'type' => 'number'],
                'is_active' => ['label' => 'نمایش در سایت', 'type' => 'bool'],
            ],
        ],
        'team' => [
            'label' => 'تیم',
            'singular' => 'عضو تیم',
            'model' => TeamMember::class,
            'title_field' => 'name',
            'order' => 'sort_order',
            'fields' => [
                'name' => ['label' => 'نام', 'type' => 'text', 'required' => true],
                'initial' => ['label' => 'حرف روی دایره', 'type' => 'text'],
                'role' => ['label' => 'سمت', 'type' => 'text'],
                'bio' => ['label' => 'توضیح', 'type' => 'textarea'],
                'sort_order' => ['label' => 'ترتیب', 'type' => 'number'],
                'is_active' => ['label' => 'نمایش در سایت', 'type' => 'bool'],
            ],
        ],
        'testimonials' => [
            'label' => 'نظر مشتریان',
            'singular' => 'نظر',
            'model' => Testimonial::class,
            'title_field' => 'name',
            'order' => 'sort_order',
            'fields' => [
                'name' => ['label' => 'نام', 'type' => 'text', 'required' => true],
                'meta' => ['label' => 'معرفی کوتاه', 'type' => 'text'],
                'quote' => ['label' => 'متن نظر', 'type' => 'textarea', 'required' => true],
                'sort_order' => ['label' => 'ترتیب', 'type' => 'number'],
                'is_active' => ['label' => 'نمایش در سایت', 'type' => 'bool'],
            ],
        ],
        'faqs' => [
            'label' => 'پرسش‌های متداول',
            'singular' => 'پرسش',
            'model' => Faq::class,
            'title_field' => 'question',
            'order' => 'sort_order',
            'fields' => [
                'question' => ['label' => 'پرسش', 'type' => 'text', 'required' => true],
                'answer' => ['label' => 'پاسخ', 'type' => 'textarea', 'required' => true],
                'sort_order' => ['label' => 'ترتیب', 'type' => 'number'],
                'is_active' => ['label' => 'نمایش در سایت', 'type' => 'bool'],
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Settings screens
    |--------------------------------------------------------------------------
    */

    'setting_groups' => [
        'general' => [
            'label' => 'اطلاعات سایت',
            'fields' => [
                'site_name' => ['label' => 'نام سایت', 'type' => 'text'],
                'site_tagline' => ['label' => 'زیرنویس لوگو', 'type' => 'text'],
                'site_logo_letter' => ['label' => 'حرف لوگو', 'type' => 'text'],
                'site_meta_description' => ['label' => 'توضیح متای صفحه', 'type' => 'textarea'],
                'footer_text' => ['label' => 'متن معرفی در فوتر', 'type' => 'textarea'],
                'copyright' => ['label' => 'متن کپی‌رایت', 'type' => 'text'],
            ],
        ],
        'contact' => [
            'label' => 'اطلاعات تماس',
            'fields' => [
                'phone_display' => ['label' => 'شماره برای نمایش', 'type' => 'text'],
                'phone_link' => ['label' => 'شماره برای تماس (مثل 982191004567+)', 'type' => 'text'],
                'phone_copy' => ['label' => 'شماره برای کپی', 'type' => 'text'],
                'email' => ['label' => 'ایمیل', 'type' => 'text'],
                'address' => ['label' => 'نشانی', 'type' => 'text'],
                'work_hours' => ['label' => 'ساعات کاری', 'type' => 'text'],
            ],
        ],
        'hero' => [
            'label' => 'بخش هیرو',
            'fields' => [
                'hero_eyebrow' => ['label' => 'نوشته‌ی بالای عنوان', 'type' => 'text'],
                'hero_title' => ['label' => 'عنوان اصلی (بخش مورد تاکید را بین ** بگذارید)', 'type' => 'text'],
                'hero_lead' => ['label' => 'متن معرفی', 'type' => 'textarea'],
                'hero_cta1' => ['label' => 'دکمه‌ی اول', 'type' => 'text'],
                'hero_cta2' => ['label' => 'دکمه‌ی دوم', 'type' => 'text'],
                'hero_note' => ['label' => 'یادداشت زیر دکمه‌ها', 'type' => 'text'],
                'hero_caption' => ['label' => 'زیرنویس عکس', 'type' => 'textarea'],
                'fact1_value' => ['label' => 'ویژگی ۱ — مقدار', 'type' => 'text'],
                'fact1_label' => ['label' => 'ویژگی ۱ — توضیح', 'type' => 'text'],
                'fact2_value' => ['label' => 'ویژگی ۲ — مقدار', 'type' => 'text'],
                'fact2_label' => ['label' => 'ویژگی ۲ — توضیح', 'type' => 'text'],
                'fact3_value' => ['label' => 'ویژگی ۳ — مقدار', 'type' => 'text'],
                'fact3_label' => ['label' => 'ویژگی ۳ — توضیح', 'type' => 'text'],
                'fact4_value' => ['label' => 'ویژگی ۴ — مقدار', 'type' => 'text'],
                'fact4_label' => ['label' => 'ویژگی ۴ — توضیح', 'type' => 'text'],
            ],
        ],
        'sections' => [
            'label' => 'عنوان بخش‌ها',
            'fields' => [
                'services_label' => ['label' => 'خدمات — برچسب', 'type' => 'text'],
                'services_title' => ['label' => 'خدمات — عنوان', 'type' => 'text'],
                'services_lead' => ['label' => 'خدمات — متن', 'type' => 'textarea'],
                'works_label' => ['label' => 'نمونه‌کارها — برچسب', 'type' => 'text'],
                'works_title' => ['label' => 'نمونه‌کارها — عنوان', 'type' => 'text'],
                'works_lead' => ['label' => 'نمونه‌کارها — متن', 'type' => 'textarea'],
                'works_note' => ['label' => 'نمونه‌کارها — یادداشت پایین', 'type' => 'textarea'],
                'about_label' => ['label' => 'درباره ما — برچسب', 'type' => 'text'],
                'about_title' => ['label' => 'درباره ما — عنوان', 'type' => 'text'],
                'about_text1' => ['label' => 'درباره ما — پاراگراف ۱', 'type' => 'textarea'],
                'about_text2' => ['label' => 'درباره ما — پاراگراف ۲', 'type' => 'textarea'],
                'about_point1_title' => ['label' => 'تعهد ۱ — عنوان', 'type' => 'text'],
                'about_point1_text' => ['label' => 'تعهد ۱ — متن', 'type' => 'text'],
                'about_point2_title' => ['label' => 'تعهد ۲ — عنوان', 'type' => 'text'],
                'about_point2_text' => ['label' => 'تعهد ۲ — متن', 'type' => 'text'],
                'about_point3_title' => ['label' => 'تعهد ۳ — عنوان', 'type' => 'text'],
                'about_point3_text' => ['label' => 'تعهد ۳ — متن', 'type' => 'text'],
                'about_fact1_value' => ['label' => 'آمار ۱ — مقدار', 'type' => 'text'],
                'about_fact1_label' => ['label' => 'آمار ۱ — توضیح', 'type' => 'text'],
                'about_fact2_value' => ['label' => 'آمار ۲ — مقدار', 'type' => 'text'],
                'about_fact2_label' => ['label' => 'آمار ۲ — توضیح', 'type' => 'text'],
                'about_fact3_value' => ['label' => 'آمار ۳ — مقدار', 'type' => 'text'],
                'about_fact3_label' => ['label' => 'آمار ۳ — توضیح', 'type' => 'text'],
                'about_fact4_value' => ['label' => 'آمار ۴ — مقدار', 'type' => 'text'],
                'about_fact4_label' => ['label' => 'آمار ۴ — توضیح', 'type' => 'text'],
                'process_label' => ['label' => 'روند کار — برچسب', 'type' => 'text'],
                'process_title' => ['label' => 'روند کار — عنوان', 'type' => 'text'],
                'process_lead' => ['label' => 'روند کار — متن', 'type' => 'textarea'],
                'pricing_label' => ['label' => 'تعرفه‌ها — برچسب', 'type' => 'text'],
                'pricing_title' => ['label' => 'تعرفه‌ها — عنوان', 'type' => 'text'],
                'pricing_lead' => ['label' => 'تعرفه‌ها — متن', 'type' => 'textarea'],
                'pricing_note' => ['label' => 'تعرفه‌ها — یادداشت پایین', 'type' => 'textarea'],
                'team_label' => ['label' => 'تیم — برچسب', 'type' => 'text'],
                'team_title' => ['label' => 'تیم — عنوان', 'type' => 'text'],
                'team_lead' => ['label' => 'تیم — متن', 'type' => 'textarea'],
                'testimonials_label' => ['label' => 'نظرات — برچسب', 'type' => 'text'],
                'testimonials_title' => ['label' => 'نظرات — عنوان', 'type' => 'text'],
                'faq_label' => ['label' => 'پرسش‌ها — برچسب', 'type' => 'text'],
                'faq_title' => ['label' => 'پرسش‌ها — عنوان', 'type' => 'text'],
                'faq_lead' => ['label' => 'پرسش‌ها — متن', 'type' => 'textarea'],
                'contact_label' => ['label' => 'تماس — برچسب', 'type' => 'text'],
                'contact_title' => ['label' => 'تماس — عنوان', 'type' => 'text'],
                'contact_lead' => ['label' => 'تماس — متن', 'type' => 'textarea'],
                'contact_note' => ['label' => 'فرم — توضیح بالای فرم', 'type' => 'textarea'],
            ],
        ],
    ],
];
