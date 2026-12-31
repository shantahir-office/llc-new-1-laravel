@props([
    'subtitle' => 'Our Retainer Tiers',
    'title' => 'Budget-Friendly Registration Packages',
    'description' =>
        'We offer premier affordability and administrative speed in trademark registration, clearance search, and registry surveillance.',
    'buttonHref' => '/#consultation',

    'plans' => [
        [
            'name' => 'Basic Package',
            'description' => 'Serial number issued within a structured 10-day timetable.',
            'price' => '$49',
            'oldPrice' => '$99',
            'note' => '+ USPTO Government Filing Fees',
            'featured' => false,
            'features' => [
                'Case & Specimen Review',
                'TEAS Form Preparation',
                'USPTO Docket Filing',
                'Official Trademark Status Alerts',
                '100% Satisfaction Guarantee',
            ],
        ],
        [
            'name' => 'Standard Package',
            'description' => 'Expedited filing within 3 to 5 business days with active surveillance.',
            'price' => '$149',
            'oldPrice' => '$219',
            'note' => '+ USPTO Government Filing Fees',
            'featured' => true,
            'features' => [
                'Everything in Basic Plan',
                'Expedited 3–5 Day Submission',
                'Federal Trademark Monitoring',
                'Comprehensive Documentation Support',
                'Priority Examiner Docket Tracking',
            ],
        ],
        [
            'name' => 'Professional Package',
            'description' => 'Acquire your official serial number with same-day priority filing.',
            'price' => '$249',
            'oldPrice' => '$329',
            'note' => '+ USPTO Government Filing Fees',
            'featured' => false,
            'features' => [
                'Same-Day Case Docket Filing',
                'Dedicated Personal Case Manager',
                '100% Approval Guarantee Protocol',
                'Complete Trademark Watch Service',
                'Unlimited Phone Consultation Support',
            ],
        ],
    ],
])
<img src="{{ asset('assets/images/icons/statue2.webp') }}" alt="statue 2" aria-hidden="true" loading="lazy" decoding="async"
    width="458" height="930"
    class="pointer-events-none absolute left-0 bottom-0 hidden w-[clamp(200px,23.9vw,458px)]  lg:block h-auto">
<div class="container 4xl:max-w-[1314px]!">

    <div class="mx-auto max-w-[920px] text-center">
        <span class="sub-title">{{ $subtitle }}</span>
        <h2 class="section-title mb-0 mt-1">{{ $title }}</h2>
        <p class="section-desc mx-auto mb-0 mt-2.5 max-w-[634px]">{{ $description }}</p>
    </div>

    {{-- Plans --}}
    <div class="mt-12 grid grid-cols-1 items-stretch gap-6 md:grid-cols-2 lg:mt-[96px] lg:grid-cols-3 4xl:gap-[26.8px]">
        @foreach ($plans as $plan)
            <article
                class="group relative flex flex-col overflow-hidden rounded-[20px] bg-white p-7 transition-all duration-500 ease-out hover:-translate-y-2 motion-reduce:transition-none motion-reduce:hover:translate-y-0 lg:p-9 4xl:p-[44.39px]
                    {{ $plan['featured']
                        ? 'shadow-[0px_22px_28px_-5.5px_rgba(0,0,0,0.1),0px_9px_11px_-6.6px_rgba(0,0,0,0.1)] pt-[52px] md:col-span-2 lg:col-span-1 lg:-mt-[9px] lg:pt-[45px] 4xl:pt-[53.27px]'
                        : 'shadow-[0px_1.1px_2.2px_rgba(0,0,0,0.05)] hover:shadow-[0px_22px_36px_-16px_rgba(0,0,0,0.2)]' }}">

                {{-- Most popular banner --}}
                @if ($plan['featured'])
                    <span
                        class="absolute inset-x-0 top-0 block bg-secondary py-[4.44px] text-center text-[9.2px] font-semibold uppercase leading-[18px] tracking-[1.22px] text-white">
                        ★ Most Popular Choice
                    </span>
                @endif

                {{-- description --}}
                <span class="block mb-0 pt-[6px] text-xl font-medium leading-9 text-primary 4xl:text-[23.63px]">
                    {{ $plan['name'] }}
                </span>
                <p class="mb-0 mt-1 max-w-[260px] text-[13px] leading-[22px] text-primary 4xl:text-[11.43px]">
                    {{ $plan['description'] }}
                </p>

                {{-- pricee --}}
                <div class="mt-[22px] flex items-baseline gap-[4.44px]">
                    <span
                        class="text-5xl font-bold leading-[1.2] tracking-[-0.62px] text-primary 4xl:text-[59.14px] 4xl:leading-[71px]">
                        {{ $plan['price'] }}
                    </span>
                    @if (!empty($plan['oldPrice']))
                        <del class="text-[13px] leading-[22px] text-primary 4xl:text-[11.43px]">
                            {{ $plan['oldPrice'] }}
                        </del>
                    @endif
                </div>
                <p class="mb-0 text-xs font-medium leading-[18px] text-primary 4xl:text-[10.32px]">
                    {{ $plan['note'] }}
                </p>

                {{-- Features --}}
                <ul class="mb-0 mt-[22px] flex flex-1 list-none flex-col gap-[8.88px] p-0 pb-[44px]">
                    @foreach ($plan['features'] as $feature)
                        <li
                            class="flex items-center gap-[6px] text-[13px] leading-[22px] text-primary 4xl:text-[11.43px]">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="10" viewBox="0 0 14 10"
                                fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                stroke-linejoin="round" aria-hidden="true" class="shrink-0">
                                <path d="M1 5l4 4 8-8" />
                            </svg>
                            {{ $feature }}
                        </li>
                    @endforeach
                </ul>

                {{-- Button --}}
                <a href="{{ url($buttonHref) }}"
                    class="mt-auto block rounded-[50px] pb-[18.3px] pt-[17.2px] text-center text-[15px] font-semibold leading-[18px] transition-all duration-300
                        {{ $plan['featured']
                            ? 'bg-primary text-white shadow-[0px_1.1px_2.2px_rgba(0,0,0,0.05)] hover:bg-secondary'
                            : 'bg-[#EAE8E7] text-primary hover:bg-primary hover:text-white' }}">
                    Get Started
                </a>
            </article>
        @endforeach
    </div>

</div>
