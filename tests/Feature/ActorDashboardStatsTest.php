<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Expense;
use App\Models\Order;
use App\Models\OrderPayment;
use App\Models\StaffLeave;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActorDashboardStatsTest extends TestCase
{
    use RefreshDatabase;

    public function test_actor_linked_advances_leaves_and_activity_appear_in_dashboard(): void
    {
        $admin = User::factory()->create(['name' => 'Admin Boss', 'role' => 'admin']);
        $zineb = User::factory()->create(['name' => 'Zineb', 'role' => 'cashier']);

        $client = Client::create([
            'code' => 'CL0001',
            'name' => 'Client Test',
            'phone' => '0555000000',
            'discount_percent' => 0,
            'credit' => 0,
        ]);

        $order = Order::create([
            'ticket_number' => 'T-1001',
            'client_id' => $client->id,
            'user_id' => $zineb->id,
            'status' => 'delivered',
            'is_paid' => false,
            'order_date' => now(),
            'target_delivery_date' => now()->addDays(2),
            'total_amount' => 4000,
            'paid_amount' => 2500,
            'balance_amount' => 1500,
            'discount_amount' => 500,
        ]);

        OrderPayment::create([
            'order_id' => $order->id,
            'user_id' => $zineb->id,
            'amount' => 2500,
            'payment_type' => 'advance',
            'payment_method' => 'cash',
            'payment_date' => now(),
        ]);

        $this->actingAs($admin);

        // 1. Admin records an advance on salary for Zineb
        $expRes = $this->post(route('admin.expenses.store'), [
            'amount' => 6000,
            'category' => 'Avance sur salaire',
            'expense_date' => now()->toDateString(),
            'user_id' => $admin->id,
            'beneficiary_user_id' => $zineb->id,
            'notes' => 'Avance Zineb semaine 2',
        ]);
        $expRes->assertRedirect();

        $this->assertDatabaseHas('expenses', [
            'user_id' => $admin->id,
            'beneficiary_user_id' => $zineb->id,
            'amount' => 6000,
            'category' => 'Avance sur salaire',
        ]);

        // 2. Admin records a 2-day leave for Zineb
        $leaveRes = $this->post(route('admin.leaves.store'), [
            'user_id' => $zineb->id,
            'type' => 'Congé payé',
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDay()->toDateString(),
            'notes' => 'Repos familial',
        ]);
        $leaveRes->assertRedirect();

        $this->assertDatabaseHas('staff_leaves', [
            'user_id' => $zineb->id,
            'recorded_by' => $admin->id,
            'type' => 'Congé payé',
            'days_count' => 2.0,
        ]);

        $leave = StaffLeave::first();

        // 3. Global dashboard displays Zineb's advance and leave in Performance par Acteur
        $globalRes = $this->get(route('admin.dashboard', ['user_id' => 'all', 'range' => 'month']));
        $globalRes->assertStatus(200);
        $globalRes->assertSee('Avances / Salaires');
        $globalRes->assertSee('Congés / Abs.');
        $globalRes->assertSee('6 000 DA');
        $globalRes->assertSee('2.0 j');

        // 4. Filtering by Zineb shows full Actor Dossier with everything related to her
        $zinebRes = $this->get(route('admin.dashboard', ['user_id' => $zineb->id, 'range' => 'month']));
        $zinebRes->assertStatus(200);
        $zinebRes->assertSee('Dossier Acteur : Zineb');
        $zinebRes->assertSee('Avance Zineb semaine 2');
        $zinebRes->assertSee('6 000 DA');
        $zinebRes->assertSee('Repos familial');
        $zinebRes->assertSee('Tickets Émis par Zineb');
        $zinebRes->assertSee('#T-1001');
        $zinebRes->assertSee('Encaissements Reçus par Zineb');

        // 5. Delete leave entry works
        $delRes = $this->delete(route('admin.leaves.destroy', $leave->id));
        $delRes->assertRedirect();
        $this->assertDatabaseMissing('staff_leaves', ['id' => $leave->id]);
    }
}
