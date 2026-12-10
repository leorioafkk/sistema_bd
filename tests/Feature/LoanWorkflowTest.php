<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class LoanWorkflowTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_member_can_request_a_book_and_librarian_can_approve_and_return_it(): void
    {
        $this->travelTo('2025-03-10 10:00:00');
        $memberRole = $this->createRoleWithPermissions('member', ['loans.create']);
        $librarianRole = $this->createRoleWithPermissions('librarian', ['loans.approve', 'loans.return']);
        $member = User::factory()->create(['role_id' => $memberRole->getKey()]);
        $otherMember = User::factory()->create(['role_id' => $memberRole->getKey()]);
        $librarian = User::factory()->create(['role_id' => $librarianRole->getKey()]);
        $book = Book::factory()->create(['stock' => 1]);

        $requestResponse = $this->actingAs($member)->post(route('loans.store'), [
            'book_id' => $book->getKey(),
            'pickup_location' => 'Mostrador de la biblioteca',
        ]);

        $requestResponse->assertRedirect(route('loans.index'));
        $loan = Loan::query()->where('user_id', $member->getKey())->firstOrFail();
        $this->assertDatabaseHas('loans', [
            'id' => $loan->getKey(),
            'status' => 'pending',
            'loan_date' => '2025-03-10 00:00:00',
            'due_date' => '2025-03-24 00:00:00',
        ]);

        $this->actingAs($otherMember)
            ->post(route('loans.store'), [
                'book_id' => $book->getKey(),
                'pickup_location' => 'Mostrador de la biblioteca',
            ])
            ->assertInvalid(['book_id']);
        $this->assertDatabaseCount('loans', 1);

        $this->actingAs($librarian)
            ->post(route('loans.approve', $loan))
            ->assertRedirect(route('loans.index'));
        $this->assertDatabaseHas('loans', [
            'id' => $loan->getKey(),
            'status' => 'active',
        ]);

        $this->post(route('loans.return', $loan))
            ->assertRedirect(route('loans.index'));
        $this->assertDatabaseHas('loans', [
            'id' => $loan->getKey(),
            'status' => 'returned',
            'return_date' => '2025-03-10 00:00:00',
        ]);
    }

    public function test_past_due_active_loan_is_displayed_as_active_without_an_overdue_label(): void
    {
        $this->travelTo('2025-03-10 10:00:00');
        $memberRole = $this->createRoleWithPermissions('member', ['loans.create']);
        $member = User::factory()->create(['role_id' => $memberRole->getKey()]);
        $book = Book::factory()->create();
        Loan::factory()->create([
            'user_id' => $member->getKey(),
            'book_id' => $book->getKey(),
            'loan_date' => '2025-02-01',
            'due_date' => '2025-02-15',
            'return_date' => null,
            'status' => 'active',
        ]);

        $response = $this->actingAs($member)->get(route('loans.index'));

        $response->assertOk();
        $response->assertSee('Activo');
        $response->assertDontSee('Atrasado');
    }

    /**
     * @param  list<string>  $permissionNames
     */
    private function createRoleWithPermissions(string $name, array $permissionNames): Role
    {
        $role = Role::query()->create(['name' => $name]);
        $permissionIds = collect($permissionNames)
            ->map(fn (string $permissionName): int => Permission::query()
                ->firstOrCreate(['name' => $permissionName])
                ->getKey())
            ->all();

        $role->permissions()->sync($permissionIds);

        return $role;
    }
}
