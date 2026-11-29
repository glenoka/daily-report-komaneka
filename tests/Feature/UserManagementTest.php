<?php

namespace Tests\Feature;

use App\Livewire\Auth\Login;
use App\Livewire\Users\Index as UsersIndex;
use App\Models\Hotel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    protected Hotel $hotel;
    protected User $admin;
    protected User $staff;

    protected function setUp(): void
    {
        parent::setUp();

        $this->hotel = Hotel::create([
            'name' => 'Komaneka at Bisma',
            'code' => 'KB',
            'is_active' => true,
        ]);

        $this->admin = User::create([
            'name' => 'Admin Manager',
            'email' => 'admin@hotel.com',
            'password' => Hash::make('1234'),
            'role' => 'admin',
            'hotel_id' => $this->hotel->id,
        ]);

        $this->staff = User::create([
            'name' => 'Existing Staff',
            'email' => 'staff@hotel.com',
            'password' => Hash::make('2345'),
            'role' => 'user',
            'hotel_id' => $this->hotel->id,
        ]);
    }

    public function test_admin_can_access_users_page_and_see_menu_link(): void
    {
        $this->actingAs($this->admin);

        $response = $this->get(route('users.index'));
        $response->assertOk()
            ->assertSee('Users &amp; Roles', false)
            ->assertSee('Manage Role')
            ->assertSee('Add Staff')
            ->assertSee('Existing Staff');
    }

    public function test_staff_cannot_access_users_page(): void
    {
        $this->actingAs($this->staff);

        $this->get(route('users.index'))->assertForbidden();
    }

    public function test_admin_can_create_staff_with_only_name_and_pin_and_staff_can_login(): void
    {
        $this->actingAs($this->admin);

        Livewire::test(UsersIndex::class)
            ->call('openCreateModal')
            ->assertSet('showFormModal', true)
            ->set('name', 'Budi Santoso')
            ->set('pin', '5678')
            ->call('save')
            ->assertHasNoErrors()
            ->assertSet('showFormModal', false)
            ->assertSee('Budi Santoso');

        $created = User::where('name', 'Budi Santoso')->first();
        $this->assertNotNull($created);
        $this->assertEquals('user', $created->role);
        $this->assertEquals($this->hotel->id, $created->hotel_id);
        $this->assertTrue(Hash::check('5678', $created->password));

        // Logout admin and login as the newly created staff using their PIN
        auth()->logout();

        Livewire::test(Login::class)
            ->set('pin', '5678')
            ->call('login')
            ->assertHasNoErrors()
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($created);
    }

    public function test_duplicate_pin_is_rejected(): void
    {
        $this->actingAs($this->admin);

        Livewire::test(UsersIndex::class)
            ->call('openCreateModal')
            ->set('name', 'Duplicate Pin User')
            ->set('pin', '2345') // already used by Existing Staff
            ->call('save')
            ->assertHasErrors(['pin'])
            ->assertSee('PIN Already In Use')
            ->assertSee('This PIN is already used by another user. Please choose a different PIN.');

        $this->assertDatabaseMissing('users', ['name' => 'Duplicate Pin User']);
    }

    public function test_admin_can_edit_and_delete_staff_via_confirmation_modal(): void
    {
        $this->actingAs($this->admin);

        Livewire::test(UsersIndex::class)
            ->call('openEditModal', $this->staff->id)
            ->set('name', 'Updated Staff Name')
            ->set('pin', '8888')
            ->call('save')
            ->assertHasNoErrors();

        $this->staff->refresh();
        $this->assertEquals('Updated Staff Name', $this->staff->name);
        $this->assertTrue(Hash::check('8888', $this->staff->password));

        Livewire::test(UsersIndex::class)
            ->call('confirmDelete', $this->staff->id)
            ->assertSet('showDeleteModal', true)
            ->assertSee('Delete staff')
            ->call('deleteConfirmed')
            ->assertSet('showDeleteModal', false);

        $this->assertDatabaseMissing('users', ['id' => $this->staff->id]);
    }

    public function test_admin_can_manage_staff_menu_permissions(): void
    {
        $this->actingAs($this->admin);

        Livewire::test(UsersIndex::class)
            ->call('openRoleModal')
            ->assertSet('showRoleModal', true)
            ->assertSee('Manage Role &amp; Menu Access', false)
            ->set('staffPermissions.reports', false)
            ->set('staffPermissions.create_report', false)
            ->call('saveRolePermissions')
            ->assertHasNoErrors()
            ->assertSet('showRoleModal', false);

        $this->assertTrue($this->staff->canAccessMenu('dashboard'));
        $this->assertFalse($this->staff->canAccessMenu('reports'));
        $this->assertFalse($this->staff->canAccessMenu('create_report'));
        $this->assertTrue($this->admin->canAccessMenu('reports'));

        // Staff no longer sees Daily Reports in navigation and gets 403 on create_report
        $this->actingAs($this->staff);
        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertDontSee('Daily Reports');

        $this->get('/reports/create')->assertForbidden();
    }
}
