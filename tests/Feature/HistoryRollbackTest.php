<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\AdminUser;
use App\Models\Destination;
use App\Models\Enquiry;
use App\Models\Faq;
use App\Models\Package;
use App\Models\PackageImage;
use App\Models\Post;
use App\Models\Testimonial;
use App\Services\History\Versions;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HistoryRollbackTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedContent();
    }

    private function admin(string $role = 'admin'): AdminUser
    {
        $user = AdminUser::create(['name' => ucfirst($role).' Person', 'email' => "$role@example.com", 'password' => 'correct-horse-battery', 'role' => $role]);
        $this->actingAs($user, 'admin');

        return $user;
    }

    private function testimonial(array $over = []): Testimonial
    {
        return Testimonial::create($over + ['name' => 'Ann', 'quote' => 'Lovely trip', 'sort' => 1, 'is_active' => true]);
    }

    private function saveTestimonial(Testimonial $t, string $quote): void
    {
        $this->put('/admin/testimonials/'.$t->id, ['name' => $t->name, 'quote' => $quote, 'is_active' => 1])->assertRedirect();
    }

    public function test_an_update_saves_before_and_after_snapshots_in_the_same_request(): void
    {
        $this->admin();
        $t = $this->testimonial();
        ActivityLog::query()->delete();

        $this->saveTestimonial($t, 'Even better');

        $log = ActivityLog::where('subject_class', Testimonial::class)->where('action', 'updated')->firstOrFail();
        $this->assertSame('Lovely trip', json_decode($log->snapshot_before, true)['attributes']['quote']);
        $this->assertSame('Even better', json_decode($log->snapshot_after, true)['attributes']['quote']);
        $this->assertSame(1, ActivityLog::where('subject_class', Testimonial::class)->count(), 'one entry, not a second field-diff line');
    }

    public function test_saving_without_changes_writes_no_entry(): void
    {
        $this->admin();
        $t = $this->testimonial();
        $this->saveTestimonial($t, 'Same words');
        ActivityLog::query()->delete();

        $this->saveTestimonial($t, 'Same words');

        $this->assertSame(0, ActivityLog::count());
    }

    public function test_a_failed_save_leaves_no_history_entry(): void
    {
        $this->admin();
        $t = $this->testimonial();
        ActivityLog::query()->delete();

        $this->put('/admin/testimonials/'.$t->id, ['name' => '', 'quote' => 'x'])->assertSessionHasErrors('name');

        $this->assertSame(0, ActivityLog::count());
        $this->assertSame('Lovely trip', $t->fresh()->quote);
    }

    public function test_the_snapshot_includes_related_data_and_a_related_only_change_is_recorded(): void
    {
        $this->admin();
        $package = Package::first();
        PackageImage::create(['package_id' => $package->id, 'path' => 'media/a.webp', 'alt' => 'A', 'sort' => 1]);
        Faq::create(['package_id' => $package->id, 'question' => 'Q1?', 'answer' => 'A1', 'sort' => 0]);
        $snap = Versions::snapshot($package->fresh());

        $this->assertSame('media/a.webp', $snap['related']['images'][0]['path']);
        $this->assertSame('Q1?', $snap['related']['faqs'][0]['question']);
        $this->assertArrayHasKey('travel_styles', $snap['related']);

        ActivityLog::query()->delete();
        $this->put('/admin/packages/'.$package->id, [
            'title' => $package->title, 'slug' => $package->slug, 'tour_type_id' => $package->tour_type_id, 'nights' => $package->nights, 'currency' => $package->currency ?: 'USD',
            'destination_id' => $package->destination_id, 'faqs' => [['question' => 'Q2?', 'answer' => 'A2']], 'images' => [], 'is_published' => $package->is_published ? 1 : 0,
        ])->assertSessionHasNoErrors();

        $log = ActivityLog::where('subject_class', Package::class)->latest('id')->first();
        $this->assertNotNull($log);
        $this->assertSame('Q1?', json_decode($log->snapshot_before, true)['related']['faqs'][0]['question']);
        $this->assertSame('Q2?', json_decode($log->snapshot_after, true)['related']['faqs'][0]['question']);
        $this->assertSame([], json_decode($log->snapshot_after, true)['related']['images']);
    }

    public function test_secrets_are_never_stored_in_a_snapshot(): void
    {
        $model = new class extends Model {
            protected $table = 'nothing';
        };
        $model->setRawAttributes(['id' => 1, 'name' => 'x', 'password' => 'hunter2-secret', 'two_factor_secret' => 'ABCDSECRET', 'ghl_api_token_enc' => 'tok-123']);

        $json = json_encode(Versions::snapshot($model));

        foreach (['hunter2-secret', 'ABCDSECRET', 'tok-123'] as $secret) {
            $this->assertStringNotContainsString($secret, $json);
        }
        $this->assertTrue(Versions::isFingerprint(Versions::snapshot($model)['attributes']['password']));
    }

    public function test_deleting_moves_to_the_trash_and_is_recorded_with_the_last_version(): void
    {
        $this->admin();
        $t = $this->testimonial(['name' => 'Gone soon']);
        ActivityLog::query()->delete();

        $this->delete('/admin/testimonials/'.$t->id)->assertRedirect();

        $this->assertNull(Testimonial::find($t->id));
        $this->assertNotNull(Testimonial::onlyTrashed()->find($t->id));
        $log = ActivityLog::where('subject_class', Testimonial::class)->firstOrFail();
        $this->assertSame('trashed', $log->action);
        $this->assertSame('Gone soon', json_decode($log->snapshot_before, true)['attributes']['name']);
        $this->get('/admin/trash')->assertOk()->assertSee('Gone soon');
    }

    public function test_restore_from_history_brings_back_selected_fields_only_and_can_be_undone(): void
    {
        $this->admin();
        $t = $this->testimonial(['name' => 'Ann', 'location' => 'Paris']);
        $this->put('/admin/testimonials/'.$t->id, ['name' => 'Bob', 'location' => 'Rome', 'quote' => 'Changed', 'is_active' => 1]);
        $log = ActivityLog::where('subject_class', Testimonial::class)->where('action', 'updated')->latest('id')->firstOrFail();

        $this->get(route('admin.history.restore.form', [$log, 'before']))->assertOk()->assertSee('Confirm and restore');
        $this->post(route('admin.history.restore', [$log, 'before']), ['fields' => ['name', 'quote'], 'confirm' => 1])->assertRedirect(route('admin.history.index'));

        $t->refresh();
        $this->assertSame('Ann', $t->name);
        $this->assertSame('Lovely trip', $t->quote);
        $this->assertSame('Rome', $t->location, 'a field that was not ticked stays as it is');
        $restore = ActivityLog::where('action', 'restored')->latest('id')->firstOrFail();
        $this->assertSame($log->id, (int) $restore->restored_from_id);

        // undo the restore with the same screen
        $this->post(route('admin.history.restore', [$restore, 'before']), ['fields' => ['name', 'quote'], 'confirm' => 1])->assertRedirect();
        $this->assertSame('Bob', $t->fresh()->name);
        $this->assertSame('Changed', $t->fresh()->quote);
    }

    public function test_restore_needs_the_confirmation_tick(): void
    {
        $this->admin();
        $t = $this->testimonial();
        $this->saveTestimonial($t, 'New');
        $log = ActivityLog::where('subject_class', Testimonial::class)->latest('id')->firstOrFail();

        $this->post(route('admin.history.restore', [$log, 'before']), ['fields' => ['quote']])->assertSessionHasErrors('confirm');
        $this->assertSame('New', $t->fresh()->quote);
    }

    public function test_restore_cleans_html_and_applies_the_form_limits(): void
    {
        $this->admin();
        $post = Post::create(['title' => 'Guide', 'slug' => 'guide', 'body' => '<p>ok</p>']);
        $snapshot = Versions::snapshot($post->fresh());
        $snapshot['attributes']['body'] = '<p>fine</p><script>alert(1)</script><img src="x" onerror="alert(2)">';
        $log = ActivityLog::create(['action' => 'updated', 'subject_type' => 'Travel guide', 'subject_class' => Post::class, 'subject_id' => $post->id, 'summary' => 'x', 'snapshot_before' => json_encode($snapshot), 'snapshot_after' => json_encode(Versions::snapshot($post->fresh()))]);

        $this->post(route('admin.history.restore', [$log, 'before']), ['fields' => ['body'], 'confirm' => 1])->assertSessionHasNoErrors();
        $body = $post->fresh()->body;
        $this->assertStringContainsString('<p>fine</p>', $body);
        $this->assertStringNotContainsString('<script', $body);
        $this->assertStringNotContainsString('onerror', $body);

        $snapshot['attributes']['title'] = str_repeat('T', 400);
        $log->update(['snapshot_before' => json_encode($snapshot)]);
        $this->post(route('admin.history.restore', [$log, 'before']), ['fields' => ['title'], 'confirm' => 1])->assertSessionHasErrors('title');
        $this->assertSame('Guide', $post->fresh()->title);
    }

    public function test_a_slug_conflict_asks_for_a_new_slug(): void
    {
        $this->admin();
        $a = Post::create(['title' => 'Alpha', 'slug' => 'alpha']);
        $before = Versions::snapshot($a->fresh());
        $a->update(['slug' => 'beta']);
        Post::create(['title' => 'Other', 'slug' => 'alpha']);
        $log = ActivityLog::create(['action' => 'updated', 'subject_type' => 'Travel guide', 'subject_class' => Post::class, 'subject_id' => $a->id, 'summary' => 'x', 'snapshot_before' => json_encode($before), 'snapshot_after' => json_encode(Versions::snapshot($a->fresh()))]);

        $this->get(route('admin.history.restore.form', [$log, 'before']))->assertOk()->assertSee('That address (slug) is taken');
        $this->post(route('admin.history.restore', [$log, 'before']), ['fields' => ['slug'], 'confirm' => 1])->assertSessionHasErrors('slug');
        $this->assertSame('beta', $a->fresh()->slug);

        $this->post(route('admin.history.restore', [$log, 'before']), ['fields' => ['slug'], 'confirm' => 1, 'new_slug' => 'alpha-two'])->assertSessionHasNoErrors();
        $this->assertSame('alpha-two', $a->fresh()->slug);
    }

    public function test_missing_photos_and_deleted_related_records_are_warnings_not_crashes(): void
    {
        $this->admin();
        $t = $this->testimonial(['photo' => null]);
        $snap = Versions::snapshot($t->fresh());
        $snap['attributes']['photo'] = 'media/vanished.webp';
        $snap['attributes']['destination_id'] = 99999;
        $snap['attributes']['quote'] = 'Old words';
        $log = ActivityLog::create(['action' => 'updated', 'subject_type' => 'Testimonial', 'subject_class' => Testimonial::class, 'subject_id' => $t->id, 'summary' => 'x', 'snapshot_before' => json_encode($snap), 'snapshot_after' => json_encode(Versions::snapshot($t->fresh()))]);

        $this->get(route('admin.history.restore.form', [$log, 'before']))->assertOk()->assertSee('no longer in the media library')->assertSee('no longer exists');
        $this->post(route('admin.history.restore', [$log, 'before']), ['fields' => ['photo', 'destination_id', 'quote'], 'confirm' => 1])->assertSessionHasNoErrors();

        $t->refresh();
        $this->assertSame('Old words', $t->quote);
        $this->assertNull($t->photo);
        $this->assertNull($t->destination_id);
    }

    public function test_a_deleted_item_can_be_restored_from_its_history_entry_after_being_removed_for_good(): void
    {
        $this->admin();
        $t = $this->testimonial(['name' => 'Back again']);
        $this->delete('/admin/testimonials/'.$t->id);
        $log = ActivityLog::where('subject_class', Testimonial::class)->where('action', 'trashed')->firstOrFail();
        Testimonial::onlyTrashed()->find($t->id)->forceDelete();

        $this->post(route('admin.history.restore', [$log, 'before']), ['confirm' => 1])->assertSessionHasNoErrors();

        $this->assertSame('Back again', Testimonial::find($t->id)?->name);
    }

    public function test_editors_can_read_history_but_get_403_on_restore_and_trash(): void
    {
        $admin = $this->admin();
        $t = $this->testimonial();
        $this->saveTestimonial($t, 'X');
        $this->put('/admin/packages/'.Package::first()->id, ['title' => 'Edited by admin', 'slug' => Package::first()->slug, 'tour_type_id' => Package::first()->tour_type_id, 'destination_id' => '', 'nights' => 5, 'currency' => 'USD']);
        $log = ActivityLog::where('subject_class', Package::class)->latest('id')->firstOrFail();

        auth('admin')->logout();
        $this->admin('editor');
        $this->get('/admin/history')->assertOk()->assertSee('Edited by admin');
        $this->get(route('admin.history.show', $log))->assertOk()->assertDontSee('Restore this version');
        $this->get(route('admin.history.restore.form', [$log, 'before']))->assertForbidden();
        $this->post(route('admin.history.restore', [$log, 'before']), ['confirm' => 1])->assertForbidden();
        $this->get('/admin/trash')->assertForbidden();
        $this->post('/admin/trash/testimonial/1/restore')->assertForbidden();
        $this->delete('/admin/trash/testimonial/1')->assertForbidden();
    }

    public function test_history_entries_cannot_be_edited_or_deleted(): void
    {
        $this->admin();
        $t = $this->testimonial();
        $this->saveTestimonial($t, 'Edit');
        $log = ActivityLog::latest('id')->firstOrFail();

        $this->put('/admin/history/'.$log->id, ['summary' => 'x'])->assertStatus(405);
        $this->delete('/admin/history/'.$log->id)->assertStatus(405);
        $this->assertNotNull(ActivityLog::find($log->id));
    }

    public function test_trash_restore_and_permanent_delete_need_the_password(): void
    {
        $this->admin();
        $t = $this->testimonial(['name' => 'Trash me']);
        $this->delete('/admin/testimonials/'.$t->id);

        $this->get('/admin/trash/testimonial/'.$t->id.'/delete')->assertOk()->assertSee('Your password');
        $this->delete('/admin/trash/testimonial/'.$t->id, ['password' => 'wrong'])->assertSessionHasErrors('password');
        $this->assertNotNull(Testimonial::onlyTrashed()->find($t->id));
        $this->delete('/admin/trash/testimonial/'.$t->id)->assertSessionHasErrors('password');

        $this->post('/admin/trash/testimonial/'.$t->id.'/restore')->assertRedirect();
        $this->assertNotNull(Testimonial::find($t->id));

        $this->delete('/admin/testimonials/'.$t->id);
        $this->delete('/admin/trash/testimonial/'.$t->id, ['password' => 'correct-horse-battery'])->assertRedirect(route('admin.trash.index'));
        $this->assertNull(Testimonial::withTrashed()->find($t->id));
    }

    public function test_the_purge_command_removes_only_old_trashed_items_and_never_enquiries(): void
    {
        $old = $this->testimonial(['name' => 'Old']);
        $recent = $this->testimonial(['name' => 'Recent']);
        $old->delete();
        $recent->delete();
        Testimonial::onlyTrashed()->whereKey($old->id)->update(['deleted_at' => now()->subDays(61)]);
        Testimonial::onlyTrashed()->whereKey($recent->id)->update(['deleted_at' => now()->subDays(10)]);
        $enquiries = Enquiry::count();

        $this->artisan('history:purge-trash')->assertSuccessful();

        $this->assertNull(Testimonial::withTrashed()->find($old->id));
        $this->assertNotNull(Testimonial::onlyTrashed()->find($recent->id));
        $this->assertSame($enquiries, Enquiry::count());
        $this->assertFalse(Versions::usesTrash(Enquiry::class));
    }
}
