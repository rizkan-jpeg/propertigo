<?php

namespace Tests\Feature;

use App\Models\Listing;
use App\Models\User;
use App\Models\Viewing;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PropertiGoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function buyer(): User
    {
        return User::factory()->create(['role' => 'user']);
    }

    private function admin(): User
    {
        return User::firstWhere('email', 'admin@demo.test');
    }

    private function available(): Listing
    {
        return Listing::where('status', 'available')->where('title', 'Ruko 3 lantai jalan utama')->first();
    }

    private function nextWorkday(int $offset = 2): string
    {
        $d = today()->addDays($offset);

        return ($d->isSunday() ? $d->addDay() : $d)->toDateString();
    }

    public function test_public_pages_render_and_drafts_stay_hidden(): void
    {
        $draft = Listing::where('status', 'draft')->first();
        $this->get('/')->assertOk()->assertSee('Listing unggulan');
        $this->get('/properti')->assertOk()->assertDontSee($draft->title);
        $this->get(route('listings.show', $draft))->assertNotFound();
        $this->get(route('listings.show', $this->available()))->assertOk()->assertSee('Masuk untuk survei');
    }

    public function test_filters_narrow_results(): void
    {
        $this->get('/properti?purpose=rent&type=apartemen')->assertOk()
            ->assertSee('Studio furnished dekat MRT')->assertDontSee('Rumah modern tropis dengan kolam');
        $this->get('/properti?city=Bandung&max=1000000000')->assertSee('Kavling siap bangun dekat tol')->assertDontSee('Townhouse minimalis cluster asri');
        $this->get('/properti?beds=4')->assertSee('Rumah modern tropis dengan kolam')->assertDontSee('Studio furnished dekat MRT');
    }

    public function test_detail_page_counts_views(): void
    {
        $l = $this->available();
        $before = $l->views;
        $this->get(route('listings.show', $l));
        $this->assertSame($before + 1, $l->fresh()->views);
    }

    public function test_roles_are_enforced(): void
    {
        $this->get('/survei')->assertRedirect('/login');
        $this->actingAs($this->buyer())->get('/admin')->assertForbidden();
        $this->actingAs($this->admin())->get('/dashboard')->assertForbidden();
    }

    public function test_favorite_toggles(): void
    {
        $u = $this->buyer();
        $l = $this->available();
        $this->actingAs($u)->post(route('listings.save', $l))->assertSessionHas('ok');
        $this->assertTrue($u->favorites()->whereKey($l->id)->exists());
        $this->actingAs($u)->post(route('listings.save', $l));
        $this->assertFalse($u->favorites()->whereKey($l->id)->exists());
        $this->actingAs($u)->get('/tersimpan')->assertOk();
    }

    public function test_buyer_can_request_viewing(): void
    {
        $u = $this->buyer();
        $l = $this->available();
        $this->actingAs($u)->post(route('viewings.store', $l), ['date' => $this->nextWorkday(), 'time' => '09:00', 'phone' => '0812 3456 7890'])
            ->assertRedirect(route('viewings.index'));
        $this->assertDatabaseHas('viewings', ['listing_id' => $l->id, 'user_id' => $u->id, 'status' => 'pending']);
        $this->actingAs($u)->get('/survei')->assertSee($l->title);
    }

    public function test_viewing_validation(): void
    {
        $u = $this->buyer();
        $l = $this->available();
        $this->actingAs($u)->post(route('viewings.store', $l), ['date' => today()->toDateString(), 'time' => '09:00', 'phone' => '081234567890'])->assertSessionHasErrors('date');
        $this->actingAs($u)->post(route('viewings.store', $l), ['date' => today()->addDays(40)->toDateString(), 'time' => '09:00', 'phone' => '081234567890'])->assertSessionHasErrors('date');
        $this->actingAs($u)->post(route('viewings.store', $l), ['date' => $this->nextWorkday(), 'time' => '20:00', 'phone' => '081234567890'])->assertSessionHasErrors('time');
        $this->actingAs($u)->post(route('viewings.store', $l), ['date' => $this->nextWorkday(), 'time' => '09:00', 'phone' => 'call me'])->assertSessionHasErrors('phone');
        $sunday = today()->next('Sunday');
        $this->actingAs($u)->post(route('viewings.store', $l), ['date' => $sunday->toDateString(), 'time' => '09:00', 'phone' => '081234567890'])->assertSessionHasErrors('date');
        $this->assertSame(0, Viewing::where('user_id', $u->id)->count());
    }

    public function test_slot_conflict_and_duplicate_are_rejected(): void
    {
        $l = $this->available();
        $date = $this->nextWorkday(3);
        $a = $this->buyer();
        $this->actingAs($a)->post(route('viewings.store', $l), ['date' => $date, 'time' => '13:00', 'phone' => '081234567890']);
        $this->actingAs($this->buyer())->post(route('viewings.store', $l), ['date' => $date, 'time' => '13:00', 'phone' => '081298765432'])->assertSessionHasErrors('time');
        $this->actingAs($a)->post(route('viewings.store', $l), ['date' => $date, 'time' => '16:00', 'phone' => '081234567890'])->assertSessionHas('error');
        $this->assertSame(1, Viewing::where("listing_id", $l->id)->whereDate("date", $date)->where("time", "13:00")->count());
        $this->assertSame(1, Viewing::where("user_id", $a->id)->count());
    }

    public function test_reserved_listing_does_not_accept_viewings(): void
    {
        $l = Listing::where('status', 'reserved')->first();
        $this->actingAs($this->buyer())->post(route('viewings.store', $l), ['date' => $this->nextWorkday(), 'time' => '09:00', 'phone' => '081234567890'])->assertStatus(422);
    }

    public function test_buyer_cancels_only_own_viewing(): void
    {
        $mine = Viewing::whereHas('user', fn ($q) => $q->where('email', 'user@demo.test'))->where('status', 'pending')->first();
        $other = Viewing::where('user_id', '!=', $mine->user_id)->where('status', 'pending')->first();
        $demo = User::firstWhere('email', 'user@demo.test');
        $this->actingAs($demo)->post(route('viewings.cancel', $other))->assertNotFound();
        $this->actingAs($demo)->post(route('viewings.cancel', $mine))->assertSessionHas('ok');
        $this->assertSame('cancelled', $mine->fresh()->status);
        $this->actingAs($demo)->post(route('viewings.cancel', $mine))->assertStatus(422);
    }

    public function test_admin_creates_updates_and_deletes_listing(): void
    {
        $admin = $this->admin();
        $data = ['title' => 'Rumah uji coba', 'purpose' => 'sale', 'type' => 'rumah', 'city' => 'Depok', 'district' => 'Margonda', 'price' => 950000000, 'land_area' => 90, 'building_area' => 70, 'bedrooms' => 2, 'bathrooms' => 1, 'certificate' => 'SHM', 'description' => 'Rumah contoh.', 'photos_text' => '1613977257363-707ba9348227, 1522708323590-d24dbb6b0267', 'status' => 'available'];
        $this->actingAs($admin)->post('/admin/listings', $data)->assertRedirect('/admin/listings');
        $l = Listing::firstWhere('title', 'Rumah uji coba');
        $this->assertSame(['1613977257363-707ba9348227', '1522708323590-d24dbb6b0267'], $l->photos);
        $this->assertSame('rumah-uji-coba', $l->slug);
        $this->actingAs($admin)->put(route('admin.listings.update', $l), ['price' => 900000000, 'featured' => '1'] + $data)->assertRedirect();
        $this->assertTrue($l->fresh()->featured);
        $this->actingAs($admin)->delete(route('admin.listings.destroy', $l->fresh()))->assertRedirect();
        $this->assertModelMissing($l);
    }

    public function test_admin_listing_validation(): void
    {
        $this->actingAs($this->admin())->post('/admin/listings', ['title' => 'X', 'purpose' => 'sale', 'type' => 'rumah', 'city' => 'A', 'district' => 'B', 'price' => 5, 'bedrooms' => 1, 'bathrooms' => 1, 'description' => 'd', 'photos_text' => 'https://evil.test/x.jpg', 'status' => 'available'])
            ->assertSessionHasErrors(['price', 'building_area', 'photos.0']);
    }

    public function test_admin_updates_viewing_status(): void
    {
        $v = Viewing::where('status', 'pending')->first();
        $this->actingAs($this->admin())->patch(route('admin.viewings.update', $v), ['status' => 'confirmed', 'agent_note' => 'Agen Rio menunggu di lobi.'])->assertSessionHas('ok');
        $this->assertSame('confirmed', $v->fresh()->status);
        $this->actingAs($this->admin())->patch(route('admin.viewings.update', $v), ['status' => 'lost'])->assertSessionHasErrors('status');
    }

    public function test_dashboards_render(): void
    {
        $this->actingAs($this->admin())->get('/admin')->assertOk()->assertSee('Agenda survei minggu ini');
        $this->actingAs($this->admin())->get('/admin/viewings')->assertOk();
        $this->actingAs($this->admin())->get('/admin/listings/create')->assertOk();
        $this->actingAs(User::firstWhere('email', 'user@demo.test'))->get('/dashboard')->assertOk()->assertSee('Survei mendatang');
    }
}
