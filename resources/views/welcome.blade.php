@extends('layout.master')

@section('content')
<div class="mx-auto flex w-full flex-col gap-4 px-3 py-3 pb-8">
  <!-- <div class="flex flex-wrap items-end justify-between gap-2 px-1">
    <div>
      <h1 class="mb-1 text-xl font-semibold text-[#344767]">Dashboard</h1>
      <p class="mb-0 text-sm text-[#8a94a6]">Your business overview at a glance.</p>
    </div>
    <span class="mt-2 text-xs text-[#8a94a6]">Clothify overview</span>
  <!-- </div> -->

  <div class="grid grid-cols-2 gap-3">
    <article class="flex min-h-[116px] flex-col justify-center rounded-md bg-[#4b75e8] px-4 py-4 text-white">
      <p class="mb-1 text-[0.78rem] font-medium text-white">Total Raw Materials</p>
      <h2 class="mb-1 text-[1.35rem] font-bold text-white">{{ $rawMaterialStocks }}</h2>
      <small class="text-[0.65rem] opacity-90">Available Stock</small>
    </article>
    <article class="flex min-h-[116px] flex-col justify-center rounded-md bg-[#a16dca] px-4 py-4 text-white">
      <p class="mb-1 text-[0.78rem] font-medium text-white">Finished Goods</p>
      <h2 class="mb-1 text-[1.35rem] font-bold text-white">{{ $finishedGoodsStock }} pcs</h2>
      <small class="text-[0.65rem] opacity-90">Ready for Shipmen</small>
    </article>
    <article class="flex min-h-[116px] flex-col justify-center rounded-md bg-[#4b75e8] px-4 py-4 text-white">
      <p class="mb-1 text-[0.78rem] font-medium text-white">Active Production</p>
      <h2 class="mb-1 text-[1.35rem] font-bold text-white">{{ number_format($activeProductionOrders) }} Orders</h2>
      <small class="text-[0.65rem] opacity-90">In Progress</small>
    </article>
    <article class="flex min-h-[116px] flex-col justify-center rounded-md bg-[#a16dca] px-4 py-4 text-white">
      <p class="mb-1 text-[0.78rem] font-medium text-white">Pending Buyer Orders</p>
      <h2 class="mb-1 text-[1.35rem] font-bold text-white">{{ number_format($pendingBuyerOrders) }} Orders</h2>
      <small class="text-[0.65rem] opacity-90">Awaiting Processing</small>
    </article>
  </div>

  <div class="grid grid-cols-1 gap-3 lg:grid-cols-4">
    <div class="min-w-0 lg:col-span-2">
      <section class="h-full rounded-lg bg-white p-4 shadow-sm">
        <div class="flex flex-wrap items-start justify-between gap-2">
          <div>
            <h2 class="mb-1 text-[0.82rem] font-semibold leading-6 tracking-normal text-[#344767]">AP and AR Balance</h2>
            <p class="mb-0 text-[0.7rem] text-[#8a94a6]">Avg. ${{ number_format($averageBalance) }}</p>
          </div>
          <div class="flex gap-2">
            <a class="cursor-pointer rounded border border-[#e9edf3] px-2 py-1 text-xs text-[#667085] no-underline transition-colors hover:border-[#a16dca] hover:bg-[#a16dca] hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#a16dca] {{ $balancePeriod === 'monthly' ? 'border-[#a16dca] bg-[#a16dca] text-white' : '' }}" href="{{ route('home', ['balance_period' => 'monthly', 'income_period' => $incomePeriod]) }}">Monthly</a>
            <a class="cursor-pointer rounded border border-[#e9edf3] px-2 py-1 text-xs text-[#667085] no-underline transition-colors hover:border-[#a16dca] hover:bg-[#a16dca] hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#a16dca] {{ $balancePeriod === 'last_year' ? 'border-[#a16dca] bg-[#a16dca] text-white' : '' }}" href="{{ route('home', ['balance_period' => 'last_year', 'income_period' => $incomePeriod]) }}">Last Year</a>
          </div>
        </div>
        <svg class="mt-2 block h-auto w-full" viewBox="0 0 700 285" role="img" aria-label="Monthly AP and AR balance chart">
          <g class="stroke-[#e9edf3] [stroke-width:1]">
            <line x1="52" y1="35" x2="650" y2="35" />
            <line x1="52" y1="80" x2="650" y2="80" />
            <line x1="52" y1="125" x2="650" y2="125" />
            <line x1="52" y1="170" x2="650" y2="170" />
            <line x1="52" y1="215" x2="650" y2="215" />
          </g>
          <g class="fill-[#7b8496] font-sans text-[11px]">
            @foreach ($balanceChart['ticks'] as $tick)
              <text x="12" y="{{ $tick['y'] + 4 }}">{{ $tick['value'] }}</text>
            @endforeach
          </g>
          <g class="fill-[#a16dca] opacity-90">
            @foreach ($balanceChart['bars'] as $bar)
              <rect x="{{ $bar['x'] }}" y="{{ $bar['y'] }}" width="27" height="{{ $bar['height'] }}" rx="1" />
            @endforeach
          </g>
          <polyline
            points="{{ $balanceChart['line'] }}"
            class="fill-none stroke-[#a16dca] stroke-[5] opacity-85 [stroke-linecap:round] [stroke-linejoin:round]"
          />
          <g class="fill-[#7b8496] font-sans text-[11px]">
            @foreach ($balanceChart['labels'] as $index => $label)
              <text x="{{ 60 + ($index * 52.36) }}" y="246">{{ $label }}</text>
            @endforeach
          </g>
        </svg>
      </section>
    </div>

    <div class="min-w-0 lg:col-span-1">
      <section class="flex h-full flex-col rounded-lg bg-white p-4 shadow-sm">
        <h2 class="mb-3 text-[0.82rem] font-semibold leading-6 tracking-normal text-[#344767]">% of Income Budget</h2>
        <div class="relative mx-auto mb-3 grid aspect-square w-[min(108px,86%)] place-items-center" role="img" aria-label="{{ $incomePercentage }} percent of income budget">
          <svg class="absolute inset-0 h-full w-full -rotate-90" viewBox="0 0 100 100" aria-hidden="true">
            <circle cx="50" cy="50" r="45" fill="none" stroke-width="8" class="stroke-[#e9edf4]" />
            <circle cx="50" cy="50" r="45" fill="none" stroke-width="8" stroke-dasharray="{{ number_format(283 * $incomePercentage / 100, 1, '.', '') }} 283" class="stroke-[#537be8]" />
          </svg>
          <span class="relative text-center text-base font-bold leading-tight text-[#344767]">{{ $incomePercentage }}%<small class="block text-[0.62rem] font-normal text-[#8a94a6]">Budget</small></span>
        </div>
        <div class="mb-3 flex justify-between text-xs text-[#8a94a6]">
          <span>Balance</span>
          <span>${{ number_format($incomeBalance) }}</span>
        </div>
        <a class="mt-auto block border-t border-[#eef0f4] pt-3 text-center text-[0.68rem] text-[#4b75e8] no-underline transition-colors hover:text-[#a16dca] hover:underline" href="{{ route('products.index') }}">View Full Report</a>
      </section>
    </div>

    <div class="min-w-0 lg:col-span-1">
      <section class="flex h-full flex-col rounded-lg bg-white p-4 shadow-sm">
        <h2 class="mb-3 text-[0.82rem] font-semibold leading-6 tracking-normal text-[#344767]">% of Expenses Budget</h2>
        <div class="relative mx-auto mb-3 grid aspect-square w-[min(108px,86%)] place-items-center" role="img" aria-label="{{ $expensePercentage }} percent of expenses budget">
          <svg class="absolute inset-0 h-full w-full -rotate-90" viewBox="0 0 100 100" aria-hidden="true">
            <circle cx="50" cy="50" r="45" fill="none" stroke-width="8" class="stroke-[#e9edf4]" />
            <circle cx="50" cy="50" r="45" fill="none" stroke-width="8" stroke-dasharray="{{ number_format(283 * $expensePercentage / 100, 1, '.', '') }} 283" class="stroke-[#a16dca]" />
          </svg>
          <span class="relative text-center text-base font-bold leading-tight text-[#344767]">{{ $expensePercentage }}%<small class="block text-[0.62rem] font-normal text-[#8a94a6]">Profit</small></span>
        </div>
        <div class="mb-3 flex justify-between text-xs text-[#8a94a6]">
          <span>Balance</span>
          <span>${{ number_format($expenseBalance) }}</span>
        </div>
        <a class="mt-auto block border-t border-[#eef0f4] pt-3 text-center text-[0.68rem] text-[#4b75e8] no-underline transition-colors hover:text-[#a16dca] hover:underline" href="{{ route('materials.index') }}">View Full Report</a>
      </section>
    </div>
  </div>

  <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
    <section class="min-w-0 rounded-lg bg-white p-4 shadow-sm lg:col-span-2">
      <div class="flex flex-wrap items-center justify-between gap-3">
        <h2 class="text-sm font-semibold leading-6 tracking-normal text-[#344767]">{{ $incomeChart['title'] }}</h2>
        <div class="flex gap-1 rounded bg-[#f3f6fb] p-1 text-[0.65rem] text-[#667085]">
          <a class="cursor-pointer rounded px-2 py-1 no-underline transition-colors hover:bg-[#a16dca] hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#a16dca] {{ $incomePeriod === 'today' ? 'bg-white font-medium shadow-sm' : '' }}" href="{{ route('home', ['income_period' => 'today', 'balance_period' => $balancePeriod]) }}">Today</a>
          <a class="cursor-pointer rounded px-2 py-1 no-underline transition-colors hover:bg-[#a16dca] hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#a16dca] {{ $incomePeriod === 'weekly' ? 'bg-white font-medium shadow-sm' : '' }}" href="{{ route('home', ['income_period' => 'weekly', 'balance_period' => $balancePeriod]) }}">Weekly</a>
          <a class="cursor-pointer rounded px-2 py-1 no-underline transition-colors hover:bg-[#a16dca] hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#a16dca] {{ $incomePeriod === 'monthly' ? 'bg-white font-medium shadow-sm' : '' }}" href="{{ route('home', ['income_period' => 'monthly', 'balance_period' => $balancePeriod]) }}">Monthly</a>
        </div>
      </div>

      <svg class="mt-4 block h-auto w-full" viewBox="0 0 700 300" role="img" aria-label="Monthly income with yearly comparison">
        <g class="stroke-[#e9edf3] [stroke-width:1]">
          <line x1="48" y1="35" x2="680" y2="35" />
          <line x1="48" y1="80" x2="680" y2="80" />
          <line x1="48" y1="125" x2="680" y2="125" />
          <line x1="48" y1="170" x2="680" y2="170" />
          <line x1="48" y1="215" x2="680" y2="215" />
        </g>
        <g class="fill-[#7b8496] font-sans text-[11px]">
          @foreach ($incomeChart['ticks'] as $tick)
            <text x="12" y="{{ $tick['y'] + 4 }}">{{ $tick['value'] }}</text>
          @endforeach
        </g>
        <g class="fill-[#a16dca] opacity-95">
          @foreach ($incomeChart['bars'] as $bar)
            <rect x="{{ $bar['x'] }}" y="{{ $bar['y'] }}" width="12" height="{{ $bar['height'] }}" rx="1" />
          @endforeach
        </g>
        <polyline
          points="{{ $incomeChart['line'] }}"
          class="fill-none stroke-[#a16dca] stroke-[3] [stroke-linecap:round] [stroke-linejoin:round]"
        />
        <g class="fill-[#7b8496] font-sans text-[11px]">
          @foreach ($incomeChart['labels'] as $index => $label)
            <text x="{{ 60 + ($index * 52.36) }}" y="239">{{ $label }}</text>
          @endforeach
        </g>
      </svg>

      <div class="mt-2 grid grid-cols-1 gap-3 border-t border-[#eef0f4] pt-3 text-xs sm:grid-cols-3">
        <div>
          <p class="mb-1 font-medium text-[#344767]">${{ number_format($salesSummary['month']) }} <span class="text-[#4b75e8]">{{ $salesSummary['change_direction'] }} {{ number_format($salesSummary['change'], 1) }}%</span></p>
          <p class="mb-0 text-[0.65rem] text-[#8a94a6]">This month</p>
        </div>
        <div>
          <p class="mb-1 font-medium text-[#344767]"><span class="mr-1 text-[#a16dca]">●</span>This Year: ${{ number_format($salesSummary['year']) }} <span class="text-[#4b75e8]">{{ $salesSummary['change_direction'] }} {{ number_format($salesSummary['change'], 1) }}%</span></p>
          <p class="mb-0 text-[0.65rem] text-[#8a94a6]">Year to date</p>
        </div>
        <div>
          <p class="mb-1 font-medium text-[#344767]"><span class="mr-1 text-[#a16dca]">●</span>Previous Year: ${{ number_format($salesSummary['previous_year']) }}</p>
          <p class="mb-0 text-[0.65rem] text-[#8a94a6]">Last year</p>
        </div>
      </div>
    </section>

    <section class="rounded-lg bg-white p-2 shadow-sm">
      <h2 class="sr-only">Listing summary</h2>
      <div class="flex h-full flex-col divide-y divide-[#eef0f4]">
        <div class="flex flex-1 flex-col justify-center px-4 py-3">
          <strong class="text-lg font-bold text-[#4b75e8]">{{ number_format($listingSummary['categories']) }} +</strong>
          <span class="text-xs text-[#8a94a6]">Total categories</span>
        </div>
        <div class="flex flex-1 flex-col justify-center px-4 py-3">
          <strong class="text-lg font-bold text-[#4b75e8]">{{ number_format($listingSummary['total']) }} +</strong>
          <span class="text-xs text-[#8a94a6]">Total Listing</span>
        </div>
        <div class="flex flex-1 flex-col justify-center px-4 py-3">
          <strong class="text-lg font-bold text-[#4b75e8]">{{ number_format($listingSummary['claimed']) }} +</strong>
          <span class="text-xs text-[#8a94a6]">Claimed Listing</span>
        </div>
        <div class="flex flex-1 flex-col justify-center px-4 py-3">
          <strong class="text-lg font-bold text-[#4b75e8]">{{ number_format($listingSummary['reported']) }} +</strong>
          <span class="text-xs text-[#8a94a6]">Reported Listing</span>
        </div>
      </div>
    </section>
  </div>

  <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
    <section class="rounded-lg bg-white p-4 shadow-sm">
      <h2 class="mb-4 text-sm font-semibold leading-6 tracking-normal text-[#344767]">Users according to packages</h2>
      <div class="overflow-x-auto">
        <table class="w-full border-collapse text-left text-xs">
          <thead>
            <tr class="bg-[#f3f7fd] text-[#8393b7]">
              <th class="rounded-l-lg px-4 py-3 font-medium">Package Name</th>
              <th class="rounded-r-lg px-4 py-3 text-right font-medium">No. Of Users</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-[#f1f3f7] text-[#8a94a6]">
            @forelse ($roleCounts as $role)
              <tr>
                <td class="px-4 py-3">{{ $role->name }}</td>
                <td class="px-4 py-3 text-right">{{ number_format($role->user_count) }}</td>
              </tr>
            @empty
              <tr>
                <td class="px-4 py-3" colspan="2">No user roles yet</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </section>

    <section class="rounded-lg bg-white p-4 shadow-sm">
      <h2 class="mb-5 text-sm font-semibold leading-6 tracking-normal text-[#344767]">Overview</h2>
      <div class="space-y-5">
        @foreach ($overview as $item)
          <div class="flex items-center gap-3">
            <span class="w-24 shrink-0 text-xs text-[#667085]">{{ $item['label'] }}</span>
            <div class="relative h-1.5 flex-1 rounded-full bg-[#f1f3f7]">
              <div class="h-full rounded-full {{ $item['color'] === '#a16dca' ? 'bg-[#a16dca]' : 'bg-[#4b8cf5]' }}" style="width: {{ $item['percentage'] }}%"></div>
              <span class="absolute -top-4 right-0 text-[0.6rem] text-[#8a94a6]">{{ $item['percentage'] }}%</span>
            </div>
          </div>
        @endforeach
      </div>
    </section>
  </div>

  <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
    <section class="rounded-xl border border-[#eef0f4] bg-white p-5 shadow-sm">
      <div class="flex items-start justify-between gap-3">
        <div>
          <h2 class="mb-1 text-sm font-semibold leading-6 tracking-normal text-[#344767]">Revenue by Category</h2>
          <p class="mb-0 text-xs text-[#8a94a6]">Sales breakdown this month</p>
        </div>
        <button class="cursor-pointer rounded-lg border border-[#e9edf3] px-3 py-1.5 text-xs text-[#667085] transition-colors hover:border-[#a16dca] hover:bg-[#a16dca] hover:text-white focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#a16dca]" type="button">Monthly</button>
      </div>
      <div class="flex flex-col items-center gap-5 py-5 sm:flex-row sm:justify-center sm:gap-8">
        <div class="relative grid place-items-center" style="width: 160px; height: 160px; flex: 0 0 160px;" role="img" aria-label="Revenue of ${{ number_format($revenueTotal) }}: {{ $primaryCategoryName }} {{ $primaryCategoryPercentage }} percent, {{ $secondaryCategoryName }} {{ $secondaryCategoryPercentage }} percent">
          <svg width="160" height="160" viewBox="0 0 100 100" style="position: absolute; inset: 0; transform: rotate(-90deg);" aria-hidden="true">
            <circle cx="50" cy="50" r="43" fill="none" stroke="#eef0f4" stroke-width="10" />
            <circle cx="50" cy="50" r="43" fill="none" stroke="#4b75e8" stroke-width="10" stroke-dasharray="{{ number_format(270.2 * $primaryCategoryPercentage / 100, 1, '.', '') }} 270.2" />
            <circle cx="50" cy="50" r="43" fill="none" stroke="#a16dca" stroke-width="10" stroke-dasharray="{{ number_format(270.2 * $secondaryCategoryPercentage / 100, 1, '.', '') }} 270.2" stroke-dashoffset="-{{ number_format(270.2 * $primaryCategoryPercentage / 100, 1, '.', '') }}" />
          </svg>
          <span class="relative text-center text-lg font-bold leading-tight text-[#344767]">${{ number_format($revenueTotal) }}<small class="block text-xs font-normal text-[#8a94a6]">Revenue</small></span>
        </div>
        <div class="flex flex-wrap justify-center gap-x-4 gap-y-3 text-xs text-[#667085] sm:flex-col">
          <span><span class="mr-1 text-[#4b75e8]">●</span>{{ $primaryCategoryName }} <strong class="font-medium">{{ $primaryCategoryPercentage }}%</strong></span>
          <span><span class="mr-1 text-[#a16dca]">●</span>{{ $secondaryCategoryName }} <strong class="font-medium">{{ $secondaryCategoryPercentage }}%</strong></span>
        </div>
      </div>
    </section>

    <section class="rounded-xl border border-[#eef0f4] bg-white p-5 shadow-sm">
      <div class="mb-2 flex items-center justify-between gap-3">
        <div>
          <h2 class="mb-1 text-sm font-semibold leading-6 tracking-normal text-[#344767]">New Customers</h2>
          <p class="mb-0 text-xs text-[#8a94a6]">Your latest customers</p>
        </div>
        <a class="text-xs font-medium text-[#4b75e8] no-underline transition-colors hover:text-[#a16dca] hover:underline" href="{{ route('customers.index') }}">View all</a>
      </div>
      <div class="divide-y divide-[#eef0f4]">
        @forelse ($customers as $index => $customer)
          <div class="flex items-center gap-3 py-2.5">
            <span class="grid shrink-0 place-items-center {{ $index % 2 === 0 ? 'bg-[#4b75e8]' : 'bg-[#a16dca]' }} text-xs font-semibold text-white" style="width: 36px; height: 36px; flex: 0 0 36px; border-radius: 50%;" aria-hidden="true">{{ strtoupper(substr($customer->customer_name, 0, 2)) }}</span>
            <div class="min-w-0 flex-1">
              <p class="mb-0 truncate text-xs font-medium text-[#344767]">{{ $customer->customer_name }}</p>
              <p class="mb-0 truncate text-[0.68rem] text-[#8a94a6]">{{ $customer->email }}</p>
            </div>
            <span class="rounded-full border {{ $index % 2 === 0 ? 'border-[#4b75e8] text-[#4b75e8]' : 'border-[#a16dca] text-[#a16dca]' }} px-2.5 py-1 text-[0.65rem] transition-colors hover:border-[#a16dca] hover:bg-[#a16dca] hover:text-white">{{ ucfirst($customer->customer_type) }}</span>
          </div>
        @empty
          <p class="py-4 text-xs text-[#8a94a6]">No customers yet</p>
        @endforelse
      </div>
    </section>
  </div>

  <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
    <article class="rounded-xl border border-[#eef0f4] border-t-4 border-t-[#4b75e8] bg-white p-5 shadow-sm">
      <div class="mb-4 flex items-center gap-3">
        <span class="grid place-items-center bg-[#4b75e8] text-lg font-bold text-white" style="width: 42px; height: 42px; flex: 0 0 42px; border-radius: 50%;" aria-hidden="true">✓</span>
        <h2 class="mb-0 text-sm font-semibold leading-6 tracking-normal text-[#344767]">Completed Payments</h2>
      </div>
      <div class="space-y-2">
        <p class="mb-0 flex items-center gap-1.5 text-xs text-[#8a94a6]">Revenue: <strong class="text-[#4b75e8]">${{ number_format($paymentSummary['completed']['amount']) }}</strong></p>
        <p class="mb-0 text-3xl font-bold leading-tight text-[#4b75e8]">{{ number_format($paymentSummary['completed']['count']) }}</p>
        <p class="mb-0 text-xs leading-5 text-[#8a94a6]">Since last week</p>
      </div>
    </article>
    <article class="rounded-xl border border-[#eef0f4] border-t-4 border-t-[#a16dca] bg-white p-5 shadow-sm">
      <div class="mb-4 flex items-center gap-3">
        <span class="grid place-items-center bg-[#a16dca] text-lg font-bold text-white" style="width: 42px; height: 42px; flex: 0 0 42px; border-radius: 50%;" aria-hidden="true">!</span>
        <h2 class="mb-0 text-sm font-semibold leading-6 tracking-normal text-[#344767]">Pending Payments</h2>
      </div>
      <div class="space-y-2">
        <p class="mb-0 flex items-center gap-1.5 text-xs text-[#8a94a6]">Revenue: <strong class="text-[#a16dca]">${{ number_format($paymentSummary['pending']['amount']) }}</strong></p>
        <p class="mb-0 text-3xl font-bold leading-tight text-[#a16dca]">{{ number_format($paymentSummary['pending']['count']) }}</p>
        <p class="mb-0 text-xs leading-5 text-[#8a94a6]">Since last week</p>
      </div>
    </article>
    <article class="rounded-xl border border-[#eef0f4] border-t-4 border-t-[#4b75e8] bg-white p-5 shadow-sm">
      <div class="mb-4 flex items-center gap-3">
        <span class="grid place-items-center bg-[#4b75e8] text-lg font-bold text-white" style="width: 42px; height: 42px; flex: 0 0 42px; border-radius: 50%;" aria-hidden="true">×</span>
        <h2 class="mb-0 text-sm font-semibold leading-6 tracking-normal text-[#344767]">Failed Payments</h2>
      </div>
      <div class="space-y-2">
        <p class="mb-0 flex items-center gap-1.5 text-xs text-[#8a94a6]">Revenue: <strong class="text-[#4b75e8]">${{ number_format($paymentSummary['failed']['amount']) }}</strong></p>
        <p class="mb-0 text-3xl font-bold leading-tight text-[#4b75e8]">{{ number_format($paymentSummary['failed']['count']) }}</p>
        <p class="mb-0 text-xs leading-5 text-[#8a94a6]">Since last week</p>
      </div>
    </article>
  </div>
</div>
@endsection
