<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class LoanReportTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_report_displays_loan_data_joined_with_member_and_book(): void
    {
        $reportRole = Role::query()->create(['name' => 'report-manager']);
        $permission = Permission::query()->create(['name' => 'reports.view']);
        $reportRole->permissions()->attach($permission);
        $member = User::factory()->create([
            'name' => 'María Lectora',
            'email' => 'maria@example.test',
        ]);
        $book = Book::factory()->create([
            'title' => 'Atlas de prueba',
            'author' => 'Autor de prueba',
        ]);
        Loan::factory()->create([
            'user_id' => $member->getKey(),
            'book_id' => $book->getKey(),
            'status' => 'active',
        ]);

        $response = $this->actingAs(
            User::factory()->create(['role_id' => $reportRole->getKey()]),
        )->get(route('admin.reports.loans'));

        $response->assertOk();
        $response->assertSee('María Lectora');
        $response->assertSee('maria@example.test');
        $response->assertSee('Atlas de prueba');
        $response->assertSee('Autor de prueba');
        $response->assertDontSee('Atrasado');
    }

    public function test_report_rejects_the_removed_overdue_filter_value(): void
    {
        $reportRole = Role::query()->create(['name' => 'report-manager']);
        $permission = Permission::query()->create(['name' => 'reports.view']);
        $reportRole->permissions()->attach($permission);
        $reporter = User::factory()->create(['role_id' => $reportRole->getKey()]);

        $response = $this->actingAs($reporter)
            ->get(route('admin.reports.loans', ['status' => 'overdue']));

        $response->assertInvalid(['status']);
    }
}
