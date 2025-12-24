@extends('layouts/layoutMaster')

@section('title', 'Dashboard')

@section('content')
    <div class="row">
        <!-- Statistics Cards -->
        @can('user-list')
            <div class="col-lg-3 col-md-6 col-12 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div class="card-info">
                                <p class="card-text">Total Cutomer</p>
                                <div class="d-flex align-items-end mb-2">
                                    <h4 class="card-title mb-0 me-2">{{ $cutomer }}</h4>
                                </div>
                                <small class="text-muted">Registered users</small>
                            </div>
                            <div class="card-icon">
                                <span class="badge bg-label-primary rounded p-2">
                                    <i class="ti ti-users ti-sm"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endcan

  

     

        @can('staff-attendance-list')
            <div class="col-lg-3 col-md-6 col-12 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div class="card-info">
                                <p class="card-text">Staff Records</p>
                                <div class="d-flex align-items-end mb-2">
                                    <h4 class="card-title mb-0 me-2">{{ $totalStaffAttendance }}</h4>
                                </div>
                                <small class="text-muted">Attendance records</small>
                            </div>
                            <div class="card-icon">
                                <span class="badge bg-label-danger rounded p-2">
                                    <i class="ti ti-clock-check ti-sm"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endcan

        <div class="col-lg-3 col-md-6 col-12 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div class="card-info">
                            <p class="card-text">Emails Sent</p>
                            <div class="d-flex align-items-end mb-2">
                                <h4 class="card-title mb-0 me-2 text-success">{{ $totalSentEmails }}</h4>
                            </div>
                            <small class="text-muted">Campaign success</small>
                        </div>
                        <div class="card-icon">
                            <span class="badge bg-label-success rounded p-2">
                                <i class="ti ti-mail-forward ti-sm"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 col-12 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div class="card-info">
                            <p class="card-text">Emails Failed</p>
                            <div class="d-flex align-items-end mb-2">
                                <h4 class="card-title mb-0 me-2 text-danger">{{ $totalFailedEmails }}</h4>
                            </div>
                            <small class="text-muted">Delivery failures</small>
                        </div>
                        <div class="card-icon">
                            <span class="badge bg-label-danger rounded p-2">
                                <i class="ti ti-mail-off ti-sm"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 col-12 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div class="card-info">
                            <p class="card-text">Scheduled Emails</p>
                            <div class="d-flex align-items-end mb-2">
                                <h4 class="card-title mb-0 me-2 text-warning">{{ $totalScheduledEmails }}</h4>
                            </div>
                            <small class="text-muted">In queue</small>
                        </div>
                        <div class="card-icon">
                            <span class="badge bg-label-warning rounded p-2">
                                <i class="ti ti-clock ti-sm"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts & Campaign Data -->
    <div class="row">
        <!-- Campaign Performance Chart -->
        <div class="col-12 col-xl-8 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h5 class="card-title mb-0">Recent Campaign Performance</h5>
                    <small class="text-muted">Last 5 Campaigns</small>
                </div>
                <div class="card-body">
                    <div id="campaignPerformanceChart"></div>
                </div>
            </div>
        </div>

        <!-- Overall Status Chart -->
        <div class="col-12 col-xl-4 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <h5 class="card-title mb-0">Overall Email Status</h5>
                </div>
                <div class="card-body">
                    <div id="overallStatusChart"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Campaigns Table -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Campaign Wise Data</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover border-top">
                        <thead>
                            <tr>
                                <th>Campaign</th>
                                <th>Sent</th>
                                <th>Failed</th>
                                <th>Scheduled</th>
                                <th>Created At</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentCampaigns as $campaign)
                                <tr>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="fw-semibold">{{ $campaign->title }}</span>
                                            <small class="text-muted">{{ $campaign->subject }}</small>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-label-success">{{ $campaign->sent_count }}</span></td>
                                    <td><span class="badge bg-label-danger">{{ $campaign->failed_count }}</span></td>
                                    <td><span class="badge bg-label-warning">{{ $campaign->scheduled_count }}</span></td>
                                    <td>{{ $campaign->created_at->format('M d, Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">No campaigns found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('vendor-style')
<link rel="stylesheet" href="{{ asset('assets/vendor/libs/apex-charts/apex-charts.css') }}" />
@endsection

@section('vendor-script')
<script src="{{ asset('assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>
@endsection

@section('page-script')
<script>
    'use strict';
    (function () {
        // Color Constants
        let cardColor, headingColor, labelColor, borderColor, legendColor;

        if (isDarkStyle) {
            cardColor = config.colors_dark.cardColor;
            headingColor = config.colors_dark.headingColor;
            labelColor = config.colors_dark.textMuted;
            legendColor = config.colors_dark.bodyColor;
            borderColor = config.colors_dark.borderColor;
        } else {
            cardColor = config.colors.cardColor;
            headingColor = config.colors.headingColor;
            labelColor = config.colors.textMuted;
            legendColor = config.colors.bodyColor;
            borderColor = config.colors.borderColor;
        }

        // Campaign Performance Chart (Bar)
        const campaignChartEl = document.querySelector('#campaignPerformanceChart');
        if (campaignChartEl) {
            const campaignChartConfig = {
                chart: {
                    height: 300,
                    type: 'bar',
                    parentHeightOffset: 0,
                    toolbar: { show: false }
                },
                series: [{
                    name: 'Sent',
                    data: @json($chartData['sent'])
                }, {
                    name: 'Failed',
                    data: @json($chartData['failed'])
                }, {
                    name: 'Scheduled',
                    data: @json($chartData['scheduled'])
                }],
                plotOptions: {
                    bar: {
                        borderRadius: 8,
                        columnWidth: '50%',
                        endingShape: 'rounded',
                        startingShape: 'rounded',
                    }
                },
                colors: [config.colors.success, config.colors.danger, config.colors.warning],
                grid: {
                    borderColor: borderColor,
                    strokeDashArray: 3,
                    padding: { bottom: -10 }
                },
                xaxis: {
                    categories: @json($chartData['categories']),
                    labels: { style: { colors: labelColor } },
                    axisBorder: { show: false },
                    axisTicks: { show: false }
                },
                yaxis: {
                    labels: { style: { colors: labelColor } }
                },
                legend: {
                    show: true,
                    position: 'bottom',
                    labels: { colors: legendColor }
                },
                dataLabels: { enabled: false },
                stroke: {
                    width: 2,
                    colors: [cardColor]
                }
            };
            new ApexCharts(campaignChartEl, campaignChartConfig).render();
        }

        // Overall Status Chart (Donut)
        const statusChartEl = document.querySelector('#overallStatusChart');
        if (statusChartEl) {
            const statusChartConfig = {
                chart: {
                    height: 300,
                    type: 'donut'
                },
                labels: ['Sent', 'Failed', 'Scheduled'],
                series: [{{ $totalSentEmails }}, {{ $totalFailedEmails }}, {{ $totalScheduledEmails }}],
                colors: [config.colors.success, config.colors.danger, config.colors.warning],
                stroke: {
                    show: false,
                    curve: 'straight'
                },
                dataLabels: {
                    enabled: true,
                    formatter: function (val, opt) {
                        return parseInt(val) + '%';
                    }
                },
                legend: {
                    show: true,
                    position: 'bottom',
                    labels: { colors: legendColor }
                },
                plotOptions: {
                    pie: {
                        donut: {
                            labels: {
                                show: true,
                                name: {
                                    fontSize: '2rem',
                                    fontFamily: 'Public Sans'
                                },
                                value: {
                                    fontSize: '1.2rem',
                                    color: legendColor,
                                    fontFamily: 'Public Sans',
                                    formatter: function (val) {
                                        return parseInt(val);
                                    }
                                }
                            }
                        }
                    }
                }
            };
            new ApexCharts(statusChartEl, statusChartConfig).render();
        }
    })();
</script>
@endsection
