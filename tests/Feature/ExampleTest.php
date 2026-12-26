<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use App\Support\VercelDemoDatabase;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\SiteContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SiteContentSeeder::class);
    }

    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('نوین‌پرداز');
        $response->assertSee('چه کارهایی انجام می‌دهیم؟');
    }

    public function test_contact_form_validates_and_saves_messages(): void
    {
        $this->postJson(route('contact.store'), [
            'name' => 'مریم رضایی',
            'phone' => '12345',
            'message' => 'درخواست مشاوره برای سایت شرکتی دارم.',
        ])->assertStatus(422);

        $this->postJson(route('contact.store'), [
            'name' => 'مریم رضایی',
            'phone' => '۰۹۱۲۱۲۳۴۵۶۷',
            'service' => 'طراحی سایت شرکتی',
            'budget' => '۲۵ تا ۴۵ میلیون',
            'message' => 'برای شرکت بازرگانی خود نیاز به وب‌سایت دوزبانه داریم.',
        ])->assertOk();

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'مریم رضایی',
            'phone' => '۰۹۱۲۱۲۳۴۵۶۷',
        ]);
    }

    public function test_admin_seeder_rejects_weak_passwords_and_works_with_cookie_session(): void
    {
        $this->setEnvVar('ADMIN_EMAIL', 'admin@novinpardaz.ir');
        $this->setEnvVar('ADMIN_PASSWORD', 'novin1405');
        DatabaseSeeder::seedAdminFromEnv();
        $this->assertSame(0, User::count());

        $this->setEnvVar('ADMIN_PASSWORD', '');
        DatabaseSeeder::seedAdminFromEnv();
        $this->assertSame(0, User::count());

        $strongPass = 'Np#VercelDemo!2026';
        $this->setEnvVar('ADMIN_PASSWORD', $strongPass);
        DatabaseSeeder::seedAdminFromEnv();
        $this->assertSame(1, User::count());

        config(['session.driver' => 'cookie']);

        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));

        $this->post(route('admin.login.attempt'), [
            'email' => 'admin@novinpardaz.ir',
            'password' => $strongPass,
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))->assertOk()->assertSee('داشبورد');

        $message = ContactMessage::create([
            'name' => 'سارا کریمی',
            'phone' => '09120001122',
            'message' => 'سلام، لطفاً هزینه فروشگاه اینترنتی را ارسال کنید.',
        ]);

        $this->get(route('admin.messages.index'))->assertOk()->assertSee('سارا کریمی');
        $this->get(route('admin.messages.show', $message))->assertOk()->assertSee('سارا کریمی');
        $this->assertTrue($message->fresh()->is_read);

        $this->post(route('admin.resources.store', 'services'), [
            'number' => '۰۷',
            'title' => 'پشتیبانی تخصصی',
            'description' => 'نگهداری ماهانه وب‌سایت',
            'includes' => "بکاپ روزانه\nبه‌روزرسانی هسته",
            'price' => 'از ۵ میلیون تومان',
            'duration' => 'ماهانه',
            'sort_order' => 7,
            'is_active' => 1,
        ])->assertRedirect(route('admin.resources.index', 'services'));

        $this->assertDatabaseHas('services', ['title' => 'پشتیبانی تخصصی']);

        $this->post(route('admin.settings.update'), [
            'site_name' => 'نوین‌پرداز دمو',
        ])->assertRedirect();

        $this->get('/')->assertOk()->assertSee('نوین‌پرداز دمو');

        $this->post(route('admin.logout'))->assertRedirect(route('home'));
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    }

    public function test_vercel_demo_database_initializes_once_without_duplication(): void
    {
        $tmpDir = sys_get_temp_dir().DIRECTORY_SEPARATOR.'np_vercel_test_'.uniqid();
        mkdir($tmpDir, 0777, true);
        $dbPath = $tmpDir.DIRECTORY_SEPARATOR.'database.sqlite';

        $origConnection = config('database.default');
        $origPath = config('database.connections.sqlite.database');
        $origVercel = getenv('VERCEL');
        $origTmp = getenv('VERCEL_TMP_DIR');

        try {
            $this->setEnvVar('VERCEL', '1');
            $this->setEnvVar('VERCEL_TMP_DIR', $tmpDir);
            $this->setEnvVar('ADMIN_EMAIL', 'admin@novinpardaz.ir');
            $this->setEnvVar('ADMIN_PASSWORD', 'Np#VercelDemo!2026');

            config([
                'database.default' => 'sqlite',
                'database.connections.sqlite.database' => $dbPath,
            ]);
            DB::purge('sqlite');

            VercelDemoDatabase::ensureReady();

            $this->assertFileExists($dbPath);
            $this->assertFileExists($dbPath.'.ready');
            $this->assertSame(6, Service::count());
            $this->assertSame(1, User::count());
            $settingsCount = Setting::count();
            $this->assertGreaterThan(10, $settingsCount);

            // Second call must be a no-op and must not duplicate seeded records.
            VercelDemoDatabase::ensureReady();
            Artisan::call('db:seed', ['--class' => SiteContentSeeder::class, '--force' => true]);

            $this->assertSame(6, Service::count());
            $this->assertSame($settingsCount, Setting::count());
        } finally {
            DB::disconnect('sqlite');
            config([
                'database.default' => $origConnection,
                'database.connections.sqlite.database' => $origPath,
            ]);
            DB::purge('sqlite');

            $this->setEnvVar('VERCEL', $origVercel === false ? '' : $origVercel);
            $this->setEnvVar('VERCEL_TMP_DIR', $origTmp === false ? '' : $origTmp);

            foreach (glob($tmpDir.DIRECTORY_SEPARATOR.'*') ?: [] as $file) {
                @unlink($file);
            }
            @rmdir($tmpDir);
        }
    }

    private function setEnvVar(string $key, string $value): void
    {
        if ($value === '') {
            putenv($key);
            unset($_ENV[$key], $_SERVER[$key]);

            return;
        }

        putenv($key.'='.$value);
        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;
    }
}
