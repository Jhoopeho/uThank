<x-layouts.app title="View Loan">
    <div class="flex flex-col gap-8">
        <div class="flex flex-col gap-3">
            <a href="{{ route('loans.index') }}" class="text-sm font-semibold text-teal-800 hover:underline dark:text-teal-200">Back to loans</a>
            <div>
                <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Loan #{{ $loan->id }}</h1>
                <p class="mt-2 text-sm text-stone-600 dark:text-stone-400">
                    For <a href="{{ route('debtors.show', $loan->debtor) }}" class="font-semibold text-teal-800 hover:underline dark:text-teal-200">{{ $loan->debtor->fname }} {{ $loan->debtor->lname }}</a>
                </p>
            </div>
        </div>

        <section class="rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900">
            <h2 class="text-xl font-semibold">Loan details</h2>
            <dl class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <dt class="text-sm text-stone-600 dark:text-stone-400">Type</dt>
                    <dd class="mt-1">{{ ucfirst($loan->type) }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-stone-600 dark:text-stone-400">Terms</dt>
                    <dd class="mt-1">{{ $loan->terms }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-stone-600 dark:text-stone-400">Principal</dt>
                    <dd class="mt-1 tabular-nums">₱{{ number_format($loan->principal, 2) }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-stone-600 dark:text-stone-400">Interest rate</dt>
                    <dd class="mt-1">{{ number_format($loan->interest_rate, 2) }}%</dd>
                </div>
                <div>
                    <dt class="text-sm text-stone-600 dark:text-stone-400">Status</dt>
                    <dd class="mt-1">{{ ucfirst($loan->status) }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-stone-600 dark:text-stone-400">Start date</dt>
                    <dd class="mt-1">{{ $loan->start_date }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-stone-600 dark:text-stone-400">End date</dt>
                    <dd class="mt-1">{{ $loan->end_date }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-stone-600 dark:text-stone-400">Release date</dt>
                    <dd class="mt-1">{{ $loan->release_date }}</dd>
                </div>
                @if ($loan->remarks)
                    <div class="sm:col-span-2 lg:col-span-3">
                        <dt class="text-sm text-stone-600 dark:text-stone-400">Remarks</dt>
                        <dd class="mt-1">{{ $loan->remarks }}</dd>
                    </div>
                @endif
            </dl>
        </section>

        <section class="flex flex-col gap-4">
            <div>
                <h2 class="text-2xl font-semibold">Recorded payments</h2>
                <p class="mt-1 text-sm text-stone-600 dark:text-stone-400">
                    {{ number_format($payments->count()) }} {{ Str::plural('payment', $payments->count()) }}
                </p>
            </div>

            <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
                <table class="w-full whitespace-nowrap text-left text-sm">
                    <caption class="sr-only">Payments for loan #{{ $loan->id }}</caption>
                    <thead class="border-b border-stone-200 bg-stone-50 text-stone-700 dark:border-stone-800 dark:bg-stone-900 dark:text-stone-300">
                        <tr>
                            <th scope="col" class="px-5 py-3 font-semibold">Date</th>
                            <th scope="col" class="px-5 py-3 font-semibold">OR No</th>
                            <th scope="col" class="px-5 py-3 font-semibold">Payee</th>
                            <th scope="col" class="px-5 py-3 text-right font-semibold">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                        @forelse ($payments as $payment)
                            <tr>
                                <td class="px-5 py-4">
                                    <time datetime="{{ $payment->paid_at->toDateTimeString() }}">{{ $payment->paid_at->format('M j, Y') }}</time>
                                </td>
                                <td class="px-5 py-4">{{ $payment->receipt_no }}</td>
                                <td class="px-5 py-4">{{ $payment->payor }}</td>
                                <td class="px-5 py-4 text-right tabular-nums">₱{{ number_format($payment->amount, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-10 text-center text-stone-600 dark:text-stone-400">No payments recorded for this loan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-layouts.app>
