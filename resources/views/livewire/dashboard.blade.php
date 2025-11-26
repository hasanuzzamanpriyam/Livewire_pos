<div wire:poll.5s class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-bold text-neutral-800 dark:text-neutral-200">Dashboard</h2>
        <div class="flex items-center gap-2 text-sm text-neutral-500 dark:text-neutral-400">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4 animate-spin">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0011.667 0l3.181-3.183m-4.991-2.695v-2.695" />
            </svg>
            <span>Updating in real-time</span>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <!-- Users Card -->
        <a href="{{ route('manage-users') }}" class="block rounded-xl border border-neutral-200 bg-white p-4 shadow-sm transition-transform duration-200 ease-in-out hover:-translate-y-1 dark:border-neutral-700 dark:bg-neutral-800">
            <div class="flex items-center gap-4">
                <div class="rounded-lg bg-slate-100 p-3 text-slate-600 dark:bg-slate-900/50 dark:text-slate-400">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-neutral-500 dark:text-neutral-400">Total Users</p>
                    <p class="text-2xl font-bold text-neutral-900 dark:text-white">{{ $usersCount }}</p>
                </div>
            </div>
        </a>

        <!-- Customers Card -->
        <a href="{{ route('manage-customers') }}" class="block rounded-xl border border-neutral-200 bg-white p-4 shadow-sm transition-transform duration-200 ease-in-out hover:-translate-y-1 dark:border-neutral-700 dark:bg-neutral-800">
            <div class="flex items-center gap-4">
                <div class="rounded-lg bg-slate-100 p-3 text-slate-600 dark:bg-slate-900/50 dark:text-slate-400">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 5.472m0 0a9.09 9.09 0 0 0-3.279 3.298m.944-5.47a5.001 5.001 0 0 0 9.51 0m-7.499-6.498a3.449 3.449 0 0 1 6.498 0" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-neutral-500 dark:text-neutral-400">Customers</p>
                    <p class="text-2xl font-bold text-neutral-900 dark:text-white">{{ $customersCount }}</p>
                </div>
            </div>
        </a>

        <!-- Items Card -->
        <a href="{{ route('manage-items') }}" class="block rounded-xl border border-neutral-200 bg-white p-4 shadow-sm transition-transform duration-200 ease-in-out hover:-translate-y-1 dark:border-neutral-700 dark:bg-neutral-800">
            <div class="flex items-center gap-4">
                <div class="rounded-lg bg-slate-100 p-3 text-slate-600 dark:bg-slate-900/50 dark:text-slate-400">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5m8.25 3.251a2.25 2.25 0 1 1 0-4.5 2.25 2.25 0 0 1 0 4.5Zm0 0v-2.031c0-1.171-.816-2.179-1.972-2.386a2.25 2.25 0 0 0-2.556 2.218v.25M12 10.751V11a2.25 2.25 0 0 1 2.25 2.25 2.25 2.25 0 0 1-4.5 0v-.25" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-neutral-500 dark:text-neutral-400">Items</p>
                    <p class="text-2xl font-bold text-neutral-900 dark:text-white">{{ $itemsCount }}</p>
                </div>
            </div>
        </a>
        
        <!-- Sales & Revenue Card -->
        <a href="{{ route('manage-sales') }}" class="block rounded-xl border border-neutral-200 bg-white p-4 shadow-sm transition-transform duration-200 ease-in-out hover:-translate-y-1 dark:border-neutral-700 dark:bg-neutral-800">
            <div class="flex items-center gap-4">
                <div class="rounded-lg bg-slate-100 p-3 text-slate-600 dark:bg-slate-900/50 dark:text-slate-400">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 0 0-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 0 1-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 0 0 3 15h-.75M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm3 0h.008v.008H18V10.5Zm-12 0h.008v.008H6V10.5Z" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-neutral-500 dark:text-neutral-400">Sales & Revenue</p>
                    <p class="text-2xl font-bold text-neutral-900 dark:text-white">{{ $salesCount }} / {{ Number::currency($totalRevenue, 'USD') }}</p>
                </div>
            </div>
        </a>
    </div>

        <!-- Chart Section -->
        <div wire:ignore x-data="chart()" x-init="init()" class="relative h-full flex-1 overflow-hidden rounded-xl border border-neutral-200 bg-white p-6 shadow-sm dark:border-neutral-700 dark:bg-neutral-800">
            <h3 class="mb-4 text-lg font-semibold text-neutral-900 dark:text-white">Revenue Overview (Last 7 Days)</h3>
            <div id="revenue-chart" class="h-[400px] w-full"></div>
        </div>

    

        <!-- ApexCharts -->
        <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

        <script>
            function chart() {
                return {
                    init() {
                        const isDarkMode = document.documentElement.classList.contains('dark');

                        const options = {
                            series: [{
                                name: 'Revenue',
                                data: @json($revenueData)
                            }],
                            chart: {
                                type: 'area',
                                height: 400,
                                toolbar: { show: false },
                                fontFamily: 'inherit',
                                background: 'transparent',
                                animations: {
                                    enabled: true,
                                    easing: 'easeinout',
                                    speed: 800,
                                }
                            },
                            colors: ['#4f46e5'],
                            fill: {
                                type: 'gradient',
                                gradient: { shadeIntensity: 1, opacityFrom: 0.7, opacityTo: 0.3, stops: [0, 90, 100] }
                            },
                            dataLabels: { enabled: false },
                            stroke: { curve: 'smooth', width: 2 },
                            markers: {
                                size: 5,
                                colors: isDarkMode ? '#1f2937' : '#ffffff',
                                strokeColors: '#4f46e5',
                                strokeWidth: 2,
                                hover: { size: 7 }
                            },
                            xaxis: {
                                categories: @json($revenueLabels),
                                axisBorder: { show: false },
                                axisTicks: { show: false },
                                labels: {
                                    style: {
                                        colors: isDarkMode ? '#9ca3af' : '#6b7280'
                                    }
                                }
                            },
                            yaxis: {
                                labels: {
                                    style: {
                                        colors: isDarkMode ? '#9ca3af' : '#6b7280'
                                    },
                                    formatter: (value) => value ? '$' + value.toFixed(2) : '$0.00'
                                }
                            },
                            grid: {
                                borderColor: isDarkMode ? '#374151' : '#e5e7eb',
                                strokeDashArray: 4,
                                yaxis: { lines: { show: true } }
                            },
                            tooltip: {
                                theme: isDarkMode ? 'dark' : 'light',
                                x: { format: 'dd MMM yyyy' },
                                y: {
                                    formatter: (value) => value ? '$' + value.toFixed(2) : '$0.00'
                                }
                            }
                        };

                        const chart = new ApexCharts(document.querySelector("#revenue-chart"), options);
                        chart.render();

                        Livewire.on('updateChart', (event) => {
                            chart.updateSeries([{
                                data: event.revenueData
                            }]);
                            chart.updateOptions({
                                xaxis: {
                                    categories: event.revenueLabels
                                }
                            });
                        });
                    }
                }
            }
        </script>
</div>