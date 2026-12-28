<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\SiteContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSmokeTest extends TestCase
{
    use RefreshDatabase;

    private function setEnvVar(string $key, string $value): void
    {
        putenv($key.'='.$value);
        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SiteContentSeeder::class);
    }

    public function test_all_admin_screens_render(): void
    {
        $this->setEnvVar('ADMIN_EMAIL', 'admin@novinpardaz.ir');
        $this->setEnvVar('ADMIN_PASSWORD', 'Np#AdminTest!2026');
        DatabaseSeeder::seedAdminFromEnv();
        $this->actingAs(User::firstOrFail());

        ContactMessage::create([
            'name' => 'سارا کریمی',
            'phone' => '09121234567',
            'service' => 'طراحی سایت',
            'budget' => '۵۰ میلیون',
            'message' => 'برای معرفی شرکت به یک سایت جدید نیاز داریم.',
            'is_read' => false,
        ]);

        $this->get(route('admin.dashboard'))->assertOk()->assertSee('آخرین درخواست‌های مشاوره');
        $this->get(route('admin.messages.index'))->assertOk()->assertSee('سارا کریمی');
        $this->get(route('admin.messages.index', ['unread' => 1]))->assertOk()->assertSee('سارا کریمی');
        $this->get(route('admin.messages.show', ContactMessage::first()))->assertOk()->assertSee('سارا کریمی');
        $this->get(route('admin.settings.edit'))->assertOk();

        foreach (array_keys(config('admin.resources')) as $resource) {
            $config = config('admin.resources.'.$resource);
            $this->get(route('admin.resources.index', $resource))->assertOk();
            $this->get(route('admin.resources.create', $resource))->assertOk();
            $first = $config['model']::first();
            if ($first) {
                $this->get(route('admin.resources.edit', [$resource, $first->id]))->assertOk();
            }
        }

        $service = \App\Models\Service::first();
        $this->get(route('admin.resources.index', ['services', 'q' => $service->title]))
            ->assertOk()->assertSee($service->title);
    }
}
