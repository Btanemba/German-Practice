<?php

namespace Tests\Feature;

use App\Models\CommunityMember;
use App\Models\User;
use Illuminate\Support\Carbon;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class CommunityMemberAdminTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        (require database_path('migrations/0001_01_01_000000_create_users_table.php'))->up();
        (require database_path('migrations/2026_03_10_120000_create_community_members_table.php'))->up();
        (require database_path('migrations/2026_03_18_000000_add_subscription_dates_to_community_members_table.php'))->up();
    }

    public function test_list_keeps_backpack_functionality_with_member_styles(): void
    {
        $member = CommunityMember::create([
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'email' => 'jane@example.com',
            'subscription_model' => '3_month',
        ]);
        $this->actingAs(User::factory()->create(), 'backpack');

        $this->get('/admin/community-member')->assertOk()
            ->assertSee('styles/admin-crud-list.css')
            ->assertSee('styles/admin-community-members.css')
            ->assertSee('Filter members')
            ->assertSee('name="status"', false)
            ->assertDontSee('name="begins_from"', false)
            ->assertDontSee('name="begins_to"', false)
            ->assertDontSee('name="ends_from"', false)
            ->assertDontSee('name="ends_to"', false)
            ->assertSee('crudTable');
        $this->post('/admin/community-member/search')->assertOk()
            ->assertSee('Jane')->assertSee('Quarterly')->assertSee('community-status--incomplete')
            ->assertSee('Edit')->assertSee('Delete')->assertDontSee('Preview');
    }

    public function test_invalid_filter_values_are_rejected(): void
    {
        $this->actingAs(User::factory()->create(), 'backpack');

        $this->from('/admin/community-member')
            ->get('/admin/community-member?status=unknown')
            ->assertRedirect('/admin/community-member')
            ->assertSessionHasErrors(['status']);
    }

    #[DataProvider('filterCases')]
    public function test_filters_apply_to_the_table_query(array $filters, array $expected): void
    {
        Carbon::setTestNow('2027-01-15 12:00:00');
        foreach ([
            ['Active', '3_month', '2027-01-15', '2027-01-15'],
            ['Upcoming', '1_month', '2027-01-16', '2027-02-15'],
            ['Expired', '3_months', '2026-10-01', '2027-01-14'],
            ['Incomplete', '1_year', null, null],
        ] as [$name, $plan, $begins, $ends]) {
            CommunityMember::create([
                'first_name' => $name,
                'last_name' => 'Member',
                'email' => strtolower($name).'@example.com',
                'subscription_model' => $plan,
                'subscription_begins' => $begins,
                'subscription_ends' => $ends,
            ]);
        }
        $this->actingAs(User::factory()->create(), 'backpack');

        $response = $this->post('/admin/community-member/search?'.http_build_query($filters))
            ->assertOk()->assertJsonPath('recordsFiltered', count($expected));
        foreach (['Active', 'Upcoming', 'Expired', 'Incomplete'] as $name) {
            in_array($name, $expected, true) ? $response->assertSee($name) : $response->assertDontSee($name);
        }
    }

    public static function filterCases(): array
    {
        return [
            'active includes both boundaries' => [['status' => 'active'], ['Active']],
            'upcoming' => [['status' => 'upcoming'], ['Upcoming']],
            'expired' => [['status' => 'expired'], ['Expired']],
            'missing dates' => [['status' => 'incomplete'], ['Incomplete']],
            'plan includes legacy values' => [['plan' => '3_month'], ['Active', 'Expired']],
            'combined plan and status' => [['plan' => '3_month', 'status' => 'active'], ['Active']],
        ];
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_edit_keeps_backpack_functionality_with_member_styles(): void
    {
        $member = CommunityMember::create([
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'email' => 'jane@example.com',
            'subscription_model' => '3_month',
        ]);
        $this->actingAs(User::factory()->create(), 'backpack');

        $this->get('/admin/community-member/'.$member->id.'/edit')->assertOk()
            ->assertSee('styles/admin-community-members.css')
            ->assertSee('Member details are read-only')
            ->assertSee('name="subscription_begins"', false)
            ->assertSee('name="subscription_ends"', false);

        $this->put('/admin/community-member/'.$member->id, [
            'id' => $member->id,
            'subscription_begins' => '2027-01-01',
            'subscription_ends' => '2027-03-31',
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->assertSame('2027-01-01', $member->fresh()->subscription_begins->format('Y-m-d'));
        $this->assertSame('2027-03-31', $member->fresh()->subscription_ends->format('Y-m-d'));
    }
}
