<form method="GET" action="{{ route('admin.product.analytics', $productKey) }}" class="mt-4 flex flex-wrap items-end gap-3">
    <div>
        <label for="activation-period" class="block text-sm font-medium text-slate-700">Reporting period (UTC)</label>
        <select id="activation-period" name="period" class="mt-1 rounded border border-slate-300 bg-white px-3 py-2">
            @foreach(['today' => 'Today', '7d' => '7 days', '28d' => '28 days', '90d' => '90 days', '12m' => '12 months'] as $period => $label)
                <option value="{{ $period }}" @selected(($activation['period'] ?? request('period', '28d')) === $period)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <button class="rounded bg-slate-900 px-4 py-2 text-white hover:bg-slate-700">Apply</button>
</form>

@if(! is_array($activation))
    <p class="mt-6 rounded border border-slate-200 bg-slate-50 p-4 text-sm text-slate-600">Activation data is not available from this product yet.</p>
@else
    <p class="mt-4 text-sm text-slate-600">{{ $activation['from'] ?? '—' }} to {{ $activation['to'] ?? '—' }} (UTC)</p>
    @if(($activation['historical_coverage'] ?? null) !== 'tracked')
        <div class="mt-4 rounded border border-orange-200 bg-orange-50 p-4 text-sm text-orange-900">
            <strong>Partial historical coverage.</strong>
            Tracking started {{ $activation['tracking_started_at'] ?? '—' }}. Earlier activity is unknown.
        </div>
    @endif
    <h2 class="mt-6 text-lg font-semibold">Signup cohort</h2>
    <p class="mt-1 text-sm text-slate-600">Milestones reached by accounts registered in this period, as of now. Payments and successful checks are independent milestones, not a fixed sequence.</p>
    <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
        @foreach([
            'signups' => 'Registrations',
            'verified_users' => 'Email verified',
            'users_with_monitors' => 'First monitor created',
            'users_with_successful_checks' => 'First successful check',
            'users_with_recorded_payment' => 'Confirmed paying users',
            'users_with_active_subscription' => 'Active subscriptions (users)',
        ] as $key => $label)
            <div class="rounded border border-slate-200 p-4">
                <div class="text-sm text-slate-600">{{ $label }}</div>
                <div class="mt-2 text-2xl font-semibold tabular-nums">{{ $activation[$key] ?? '—' }}</div>
            </div>
        @endforeach
    </div>

    <div class="mt-4 grid gap-3 sm:grid-cols-2">
        @foreach(['activation_rate_percent' => 'Activation rate', 'signup_to_paid_percent' => 'Signup to paid'] as $key => $label)
            <div class="rounded border border-slate-200 p-4">
                <div class="text-sm text-slate-600">{{ $label }}</div>
                <div class="mt-2 text-2xl font-semibold tabular-nums">{{ isset($activation[$key]) ? number_format((float) $activation[$key], 1).'%' : '—' }}</div>
            </div>
        @endforeach
    </div>

    <h2 class="mt-6 text-lg font-semibold">Workspace engagement</h2>
    <p class="mt-1 text-sm text-slate-600">Recorded human workspace visits, across all account registration dates.</p>
    <div class="mt-4 grid gap-3 sm:grid-cols-2">
        @foreach(['active_workspace_users' => 'Active users', 'returning_workspace_users' => 'Returning users (2+ days)'] as $key => $label)
            <div class="rounded border border-slate-200 p-4">
                <div class="text-sm text-slate-600">{{ $label }}</div>
                <div class="mt-2 text-2xl font-semibold tabular-nums">{{ $activation[$key] ?? '—' }}</div>
            </div>
        @endforeach
    </div>

    <p class="mt-5 text-sm text-slate-600">Excluded test/operator accounts: {{ $activation['excluded_accounts'] ?? '—' }}. {{ $activation['coverage_note'] ?? '' }}</p>
    <p class="mt-2 text-sm text-slate-600">Traffic, visitor-to-signup conversion and historical revenue series are not available from this report.</p>
@endif
