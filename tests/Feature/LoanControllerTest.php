<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LoanControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guests_can_browse_loans_and_find_the_view_link(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();
        $loanId = $this->insertLoan($debtorId);

        $response = $this->get('/loans');

        $response->assertOk()
            ->assertSeeText('Ana Reyes')
            ->assertSeeText('Monthly')
            ->assertSeeText('12')
            ->assertSeeText('₱10,000.00')
            ->assertSeeText('View')
            ->assertDontSeeText('Action')
            ->assertSee(route('loans.show', $loanId))
            ->assertDontSee(route('debtors.show', $debtorId));
    }

    public function test_guests_see_an_empty_state_when_there_are_no_loans(): void
    {
        $this->withoutVite();

        $this->get('/loans')
            ->assertOk()
            ->assertSeeText('No loans to display.');
    }

    public function test_guests_can_paginate_through_all_loans(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();

        for ($loanNumber = 1; $loanNumber <= 26; $loanNumber++) {
            $this->insertLoan($debtorId, $loanNumber === 26 ? 'final' : 'monthly');
        }

        $this->get('/loans')
            ->assertOk()
            ->assertSeeText('26 loans')
            ->assertDontSeeText('Final')
            ->assertSee(route('loans.index', ['page' => 2]));

        $this->get('/loans?page=2')
            ->assertOk()
            ->assertSeeText('26 loans')
            ->assertSeeText('Final');
    }

    public function test_guests_can_view_loan_details_and_unique_related_payments(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();
        $loanId = $this->insertLoan($debtorId);
        $firstScheduleId = $this->insertPaymentSchedule($loanId, '2026-11-01');
        $secondScheduleId = $this->insertPaymentSchedule($loanId, '2026-12-01');
        $paymentId = $this->insertPayment(802001, '2026-11-18 10:30:00', 'Ana Reyes', 2500);
        $this->insertPaymentAllocation($paymentId, $firstScheduleId);
        $this->insertPaymentAllocation($paymentId, $secondScheduleId);

        $otherLoanId = $this->insertLoan($debtorId, 'weekly');
        $otherScheduleId = $this->insertPaymentSchedule($otherLoanId, '2026-11-25');
        $otherPaymentId = $this->insertPayment(802002, '2026-11-25 10:30:00', 'Other Payor', 500);
        $this->insertPaymentAllocation($otherPaymentId, $otherScheduleId);

        $response = $this->get('/loans/'.$loanId);

        $response->assertOk()
            ->assertViewIs('loans.show')
            ->assertSeeText('Loan #'.$loanId)
            ->assertSeeText('Ana Reyes')
            ->assertDontSee(route('debtors.show', $debtorId))
            ->assertSeeText('Nov 18, 2026')
            ->assertSeeText('₱2,500.00')
            ->assertDontSeeText('Other Payor')
            ->assertDontSeeText('802002');

        $this->assertSame(1, substr_count($response->getContent(), '802001'));
    }

    public function test_the_loan_detail_page_returns_not_found_for_a_missing_loan(): void
    {
        $this->get('/loans/1')->assertNotFound();
    }

    private function insertDebtor(): int
    {
        return DB::table('debtors')->insertGetId([
            'fname' => 'Ana',
            'lname' => 'Reyes',
            'barangay' => 'Poblacion',
            'town' => 'Dauis',
            'province' => 'Bohol',
            'email' => 'ana@example.test',
            'cell_no' => '09000000001',
            'reference' => 'Leo Reyes',
            'reference_no' => '09000000002',
            'occupation' => 'Teacher',
            'credit_limit' => 30000,
        ]);
    }

    private function insertLoan(int $debtorId, string $type = 'monthly'): int
    {
        return DB::table('loans')->insertGetId([
            'debtor_id' => $debtorId,
            'type' => $type,
            'principal' => 10000,
            'terms' => 12,
            'interest_rate' => 12,
            'start_date' => '2026-01-01',
            'end_date' => '2026-12-01',
            'status' => 'approved',
            'release_date' => '2026-01-01',
        ]);
    }

    private function insertPaymentSchedule(int $loanId, string $date): int
    {
        return DB::table('payment_schedules')->insertGetId([
            'loan_id' => $loanId,
            'date' => $date,
            'payable' => 1000,
            'principal' => 900,
            'interest' => 100,
            'balance' => 0,
        ]);
    }

    private function insertPayment(int $receiptNumber, string $paidAt, string $payor, int $amount): int
    {
        return DB::table('payments')->insertGetId([
            'receipt_no' => $receiptNumber,
            'paid_at' => $paidAt,
            'method' => 'cash',
            'amount' => $amount,
            'payor' => $payor,
        ]);
    }

    private function insertPaymentAllocation(int $paymentId, int $scheduleId): void
    {
        DB::table('paid_payment_schedules')->insert([
            'payment_id' => $paymentId,
            'payment_schedule_id' => $scheduleId,
            'amount' => 1000,
            'principal' => 900,
            'interest' => 100,
        ]);
    }
}
