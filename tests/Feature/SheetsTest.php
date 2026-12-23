<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use App\Models\Setting;
use App\Services\SheetsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SheetsTest extends TestCase
{
    use RefreshDatabase;

    private const URL = 'https://script.google.com/macros/s/AKfycbxTEST123/exec';

    private function admin(): void
    {
        $a = AdminUser::create(['name' => 'A', 'email' => 'a@example.com', 'password' => 'correct-horse-battery', 'role' => 'admin']);
        $this->actingAs($a, 'admin');
        Setting::flush();
    }

    public function test_admin_saves_url_encrypted_and_enables(): void
    {
        $this->admin();
        $this->get('/admin/google-sheets')->assertOk()->assertSee('const TOKEN');
        $this->put('/admin/google-sheets', ['sheets_webhook_url' => self::URL, 'sheets_enabled' => '1'])->assertRedirect('/admin/google-sheets');
        Setting::flush();

        $this->assertStringNotContainsString('AKfycbx', (string) Setting::get('sheets_webhook_url_enc'));
        $this->assertTrue(app(SheetsService::class)->enabled());
        $this->assertSame(self::URL, app(SheetsService::class)->url());
    }

    public function test_accepts_workspace_url_format(): void
    {
        $this->admin();
        $this->put('/admin/google-sheets', ['sheets_webhook_url' => 'https://script.google.com/a/macros/example.com/s/AKfycbyTEST-_1/exec'])->assertSessionHasNoErrors();
        $this->put('/admin/google-sheets', ['sheets_webhook_url' => 'https://script.google.com/macros/a/example.com/s/AKfycbyTEST-_1/exec'])->assertSessionHasNoErrors();
    }

    public function test_rejects_non_google_url(): void
    {
        $this->admin();
        $this->put('/admin/google-sheets', ['sheets_webhook_url' => 'https://evil.example.com/exec'])->assertSessionHasErrors('sheets_webhook_url');
    }

    public function test_test_row_posts_token_and_reports_result(): void
    {
        $this->admin();
        $this->put('/admin/google-sheets', ['sheets_webhook_url' => self::URL, 'sheets_enabled' => '1']);
        Setting::flush();

        Http::fake(['script.google.com/*' => Http::sequence()->push(['ok' => true])->push(['ok' => false, 'error' => 'Wrong token'])]);
        $this->post('/admin/google-sheets/test')->assertSessionHas('status');
        Http::assertSent(fn ($r) => $r['token'] === app(SheetsService::class)->token() && array_keys($r['fields']) === SheetsService::HEADERS);

        $this->post('/admin/google-sheets/test')->assertSessionHas('sheets_error');
    }

    public function test_editors_cannot_open_sheets_settings(): void
    {
        $e = AdminUser::create(['name' => 'E', 'email' => 'e@example.com', 'password' => 'correct-horse-battery', 'role' => 'editor']);
        $this->actingAs($e, 'admin')->get('/admin/google-sheets')->assertForbidden();
    }

    public function test_quiz_answers_become_their_own_columns(): void
    {
        $e = new \App\Models\Enquiry(['form_name' => 'hero_quiz', 'first_name' => 'A', 'last_name' => 'B', 'email' => 'a@b.co',
            'quiz_answers' => ['time_of_year' => 'Spring', 'travel_style' => 'Driving yourself', 'group_size' => '3', 'nights' => '7 to 8', 'flights_booked' => 'Yes']]);
        $f = app(SheetsService::class)->row($e);

        $this->assertSame('Spring', $f['Time of year']);
        $this->assertSame('3', $f['Group size']);
        $this->assertSame('7 to 8', $f['Nights']);
        $this->assertSame('Driving yourself', $f['Travel style']);
        $this->assertSame('Yes', $f['Flights booked']);
        $this->assertArrayNotHasKey('Quiz answers', $f);
    }

    private function enquiry(string $form, ?\App\Models\Package $package): \App\Models\Enquiry
    {
        $e = \App\Models\Enquiry::create([
            'form_name' => $form, 'first_name' => 'Ann', 'last_name' => 'Lee', 'email' => 'ann@example.com',
            'phone_country' => '+1', 'phone_e164' => '+15551234567', 'country_code' => 'US', 'consent_text' => 'x', 'consented_at' => now(), 'ip_address' => '127.0.0.1', 'user_agent' => 'test', 'page_url' => 'https://example.test/', 'consent_given' => true, 'terms_version' => '1',
            'package_id' => $package?->id, 'package_name' => $package?->title,
        ]);

        return $e->fresh();
    }

    public function test_package_enquiries_go_to_their_tour_type_tab_with_the_package_name(): void
    {
        $this->seedContent();
        $sheets = app(SheetsService::class);
        foreach (['self-drive' => 'Self Drive', 'chauffeur-driven' => 'Chauffeur Driven', 'coach-tours' => 'Coach Tours'] as $slug => $tab) {
            $package = \App\Models\Package::whereHas('tourType', fn ($q) => $q->where('slug', $slug))->firstOrFail();
            foreach (['package_quote', 'hero_quiz', 'package_question'] as $form) {
                $e = $this->enquiry($form, $package);
                $this->assertSame($tab, SheetsService::tabForEnquiry($e), "{$form} about a {$slug} package");
                $row = $sheets->row($e);
                $this->assertSame($package->title, $row['Package']);
                $keys = array_keys($row);
                $this->assertSame('Package', $keys[array_search('Form', $keys, true) + 1], 'the package name follows the Form column');
            }
        }
    }

    public function test_enquiries_without_a_package_keep_their_form_tabs(): void
    {
        $this->seedContent();
        $sheets = app(SheetsService::class);
        $this->assertSame('Hero quiz', SheetsService::tabForEnquiry($this->enquiry('hero_quiz', null)));
        $this->assertSame('Get a Quote', SheetsService::tabForEnquiry($this->enquiry('header_modal', null)));
        $this->assertSame('Contact', SheetsService::tabForEnquiry($this->enquiry('contact', null)));
        $row = $sheets->row($this->enquiry('hero_quiz', null));
        $this->assertSame('Package', array_keys($row)[9], 'the existing tabs keep their column order');
    }

    public function test_the_sync_job_sends_a_package_enquiry_to_its_tab(): void
    {
        $this->seedContent();
        $this->admin();
        $this->put('/admin/google-sheets', ['sheets_webhook_url' => self::URL, 'sheets_enabled' => '1']);
        Setting::flush();
        Http::fake(['script.google.com/*' => Http::response(['ok' => true])]);

        $package = \App\Models\Package::whereHas('tourType', fn ($q) => $q->where('slug', 'self-drive'))->firstOrFail();
        $e = $this->enquiry('package_quote', $package);
        (new \App\Jobs\SyncEnquiryToSheet($e->id))->handle(app(SheetsService::class));

        Http::assertSent(fn ($r) => $r['tab'] === 'Self Drive' && $r['fields']['Package'] === $package->title && in_array('Package', $r['headers'], true));
        $this->assertSame('synced', $e->fresh()->sheet_status);
    }
}
