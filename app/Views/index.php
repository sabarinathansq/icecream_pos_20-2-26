<!-- Dashboard Content - Add this after your navbar -->
<div class="container-fluid py-4 px-2 px-md-4" style="background: #f5f5f5; min-height: 100vh;">
   <div class="mb-4"> 
     <h5 class="mb-0">Welcome <strong><?= session('login')['name'] ?></strong></h5>
    </div>

    <!-- All Sections in One Row -->
    <div class="row g-2 g-md-3 mb-2">
        <!-- Sales Overview Section -->
        <div class="col-xl-4">
            <div class="card shadow-lg border-0 h-100 mb-0">
                <div class="card-body p-2 p-md-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="mb-0 fw-bold">Sales Overview</h6>
                        <div>
                            <i class="bi bi-funnel text-muted me-2"></i>
                            <i class="bi bi-arrow-clockwise text-muted me-2"></i>
                            <i class="bi bi-three-dots text-muted"></i>
                        </div>
                    </div>
                    
                    <div class="row g-2">
                        <div class="col-6">
                            <div class="p-2 p-md-3 rounded border h-100">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="rounded me-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: #dbeafe;">
                                        <i class="ri-shopping-basket-line" style="color: #3b82f6; font-size: 20px;"></i>
                                    </div>
                                    <small class="text-muted fw-semibold" style="font-size: 11px;">LAST YEAR SALES</small>
                                </div>
                                <h5 class="fw-bold mb-1" style="font-size: 18px;">₹14,52,300</h5>
                                <small class="text-muted" style="font-size: 11px;">Total Revenue 2024</small>
                            </div>
                        </div>
                        
                        <div class="col-6">
                            <div class="p-2 p-md-3 rounded border h-100">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="rounded me-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: #fef3c7;">
                                        <i class="ri-shopping-basket-line" style="color: #f59e0b; font-size: 20px;"></i>
                                    </div>
                                    <small class="text-muted fw-semibold" style="font-size: 11px;">THIS YEAR SALES</small>
                                </div>
                                <h5 class="fw-bold mb-1" style="font-size: 18px;">₹17,89,450</h5>
                                <small class="text-muted" style="font-size: 11px;">Total Revenue 2025</small>
                            </div>
                        </div>
                        
                        <div class="col-6">
                            <div class="p-2 p-md-3 rounded border h-100">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="rounded me-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: #e0e7ff;">
                                        <i class="ri-file-text-line" style="color: #6366f1; font-size: 20px;"></i>
                                    </div>
                                    <small class="text-muted fw-semibold" style="font-size: 11px;">THIS MONTH SALES</small>
                                </div>
                                <h5 class="fw-bold mb-1" style="font-size: 18px;">₹1,82,480</h5>
                                <small class="text-muted" style="font-size: 11px;">November 2025</small>
                            </div>
                        </div>
                        
                        <div class="col-6">
                            <div class="p-2 p-md-3 rounded border h-100">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="rounded me-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: #dcfce7;">
                                        <i class="ri-file-text-line" style="color: #22c55e; font-size: 20px;"></i>
                                    </div>
                                    <small class="text-muted fw-semibold" style="font-size: 11px;">TODAY SALES</small>
                                </div>
                                <h5 class="fw-bold mb-1" style="font-size: 18px;">₹24,500</h5>
                                <small class="text-muted" style="font-size: 11px;">25 Nov 2025</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Purchase Overview Section -->
        <div class="col-xl-4">
            <div class="card shadow-lg border-0 h-100 mb-0">
                <div class="card-body p-2 p-md-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="mb-0 fw-bold">Purchase Overview</h6>
                        <div>
                            <i class="bi bi-funnel text-muted me-2"></i>
                            <i class="bi bi-arrow-clockwise text-muted me-2"></i>
                            <i class="bi bi-three-dots text-muted"></i>
                        </div>
                    </div>
                    
                    <div class="row g-2">
                        <div class="col-6">
                            <div class="p-2 p-md-3 rounded border h-100">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="rounded me-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: #f3e8ff;">
                                        <i class="ri-shopping-basket-line" style="color: #a855f7; font-size: 20px;"></i>
                                    </div>
                                    <small class="text-muted fw-semibold" style="font-size: 11px;">LAST YEAR PURCHASE</small>
                                </div>
                                <h5 class="fw-bold mb-1" style="font-size: 18px;">₹9,81,200</h5>
                                <small class="text-muted" style="font-size: 11px;">Total Purchase 2024</small>
                            </div>
                        </div>
                        
                        <div class="col-6">
                            <div class="p-2 p-md-3 rounded border h-100">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="rounded me-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: #cffafe;">
                                        <i class="ri-money-dollar-box-line" style="color: #06b6d4; font-size: 20px;"></i>
                                    </div>
                                    <small class="text-muted fw-semibold" style="font-size: 11px;">THIS YEAR PURCHASE</small>
                                </div>
                                <h5 class="fw-bold mb-1" style="font-size: 18px;">₹11,56,800</h5>
                                <small class="text-muted" style="font-size: 11px;">Total Purchase 2025</small>
                            </div>
                        </div>
                        
                        <div class="col-6">
                            <div class="p-2 p-md-3 rounded border h-100">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="rounded me-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: #fed7aa;">
                                        <i class="ri-shopping-cart-2-line" style="color: #f97316; font-size: 20px;"></i>
                                    </div>
                                    <small class="text-muted fw-semibold" style="font-size: 11px;">THIS MONTH PURCHASE</small>
                                </div>
                                <h5 class="fw-bold mb-1" style="font-size: 18px;">₹1,15,780</h5>
                                <small class="text-muted" style="font-size: 11px;">November 2025</small>
                            </div>
                        </div>
                        
                        <div class="col-6">
                            <div class="p-2 p-md-3 rounded border h-100">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="rounded me-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: #fecaca;">
                                        <i class="ri-shopping-cart-2-line" style="color: #ef4444; font-size: 20px;"></i>
                                    </div>
                                    <small class="text-muted fw-semibold" style="font-size: 11px;">NUMBER OF PURCHASES</small>
                                </div>
                                <h5 class="fw-bold mb-1" style="font-size: 18px;">1,245</h5>
                                <small class="text-muted" style="font-size: 11px;">Total Orders</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stock Section with Gauge -->
        <div class="col-xl-4">
            <div class="card shadow-lg border-0 h-100 mb-0">
                <div class="card-body p-2 p-md-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="mb-0 fw-bold">Stock</h6>
                        <div>
                            <i class="bi bi-funnel text-muted me-2"></i>
                            <i class="bi bi-arrow-clockwise text-muted me-2"></i>
                            <i class="bi bi-three-dots text-muted"></i>
                        </div>
                    </div>
                    
                    <!-- Stock Gauge -->
                    <div class="text-center mb-3" style="position: relative; overflow: hidden;">
                        <div style="max-width: 250px; margin: 0 auto; position: relative;">
                            <canvas id="stockGauge"></canvas>
                            <div style="position: absolute; top: 60%; left: 50%; transform: translate(-50%, -50%);">
                                <h4 class="fw-bold mb-0">15200</h4>
                                <small class="text-muted" style="font-size: 10px;">Total Items</small>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Legend -->
                    <div class="d-flex justify-content-center gap-2 gap-md-3 mb-3 flex-wrap">
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle me-1" style="width: 10px; height: 10px; background: #ef4444;"></div>
                            <small style="font-size: 10px;">Damage Stock</small>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="rounded-circle me-1" style="width: 10px; height: 10px; background: #22c55e;"></div>
                            <small style="font-size: 10px;">Working Stock</small>
                        </div>
                    </div>
                    
                    <!-- Stock Grid -->
                    <div class="row g-2">
                        <div class="col-6">
                            <div class="p-2 p-md-3 rounded text-center border h-100">
                                <div class="d-flex justify-content-center mb-2">
                                    <div class="rounded d-flex align-items-center justify-content-center" style="width: 35px; height: 35px; background: #dcfce7;">
                                        <i class="ri-store-3-line" style="color: #22c55e; font-size: 18px;"></i>
                                    </div>
                                </div>
                                <h5 class="fw-bold mb-1" style="font-size: 18px;">12,800</h5>
                                <small class="text-muted" style="font-size: 11px;">Working Stock</small>
                            </div>
                        </div>
                        
                        <div class="col-6">
                            <div class="p-2 p-md-3 rounded text-center border h-100">
                                <div class="d-flex justify-content-center mb-2">
                                    <div class="rounded d-flex align-items-center justify-content-center" style="width: 35px; height: 35px; background: #fecaca;">
                                        <i class="fas fa-box-open" style="color: #ef4444; font-size: 18px;"></i>
                                    </div>
                                </div>
                                <h5 class="fw-bold mb-1" style="font-size: 18px;">380</h5>
                                <small class="text-muted" style="font-size: 11px;">Damage Stock</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="row g-2 g-md-3">
        <!-- Sales Statistics Line Chart -->
        <div class="col-lg-8">
           <div class="card shadow-lg border-0 h-100 mb-0">
                <div class="card-body p-2 p-md-3">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h6 class="mb-1 fw-bold">Sales Statistics</h6>
                            <small class="text-muted">
                                <span class="text-success fw-semibold">₹85,33,260</span>
                                <span class="ms-2 text-success"><i class="bi bi-arrow-up"></i> 95% More than last year</span>
                            </small>
                        </div>
                        <div>
                            <i class="bi bi-funnel text-muted me-2"></i>
                            <i class="bi bi-arrow-clockwise text-muted me-2"></i>
                            <i class="bi bi-three-dots text-muted"></i>
                        </div>
                    </div>
                    <canvas id="salesChart" height="90"></canvas>
                </div>
            </div>
        </div>

        <!-- Top Selling Items Pie Chart -->
        <div class="col-lg-4">
            <div class="card shadow-lg border-0 h-100 mb-0">
                <div class="card-body p-2 p-md-3">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="mb-0 fw-bold">Top Selling Items</h6>
                        <div>
                            <i class="bi bi-funnel text-muted me-2"></i>
                            <i class="bi bi-arrow-clockwise text-muted me-2"></i>
                            <i class="bi bi-three-dots text-muted"></i>
                        </div>
                    </div>
                    <div style="max-width: 280px; margin: 0 auto;">
                        <canvas id="pieChart"></canvas>
                    </div>
                    <div class="mt-3">
                        <div class="row g-2">
                            <div class="col-6">
                                <div class="d-flex align-items-center">
                                    <span class="rounded-circle me-2" style="width: 10px; height: 10px; background: #3b82f6;"></span>
                                    <small style="font-size: 10px;">VANILLA SCOOPS</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="d-flex align-items-center">
                                    <span class="rounded-circle me-2" style="width: 10px; height: 10px; background: #f97316;"></span>
                                    <small style="font-size: 10px;">CHOCOLATE CONES</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="d-flex align-items-center">
                                    <span class="rounded-circle me-2" style="width: 10px; height: 10px; background: #06b6d4;"></span>
                                    <small style="font-size: 10px;">SUNDAES</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="d-flex align-items-center">
                                    <span class="rounded-circle me-2" style="width: 10px; height: 10px; background: #22c55e;"></span>
                                    <small style="font-size: 10px;">MILKSHAKES</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="d-flex align-items-center">
                                    <span class="rounded-circle me-2" style="width: 10px; height: 10px; background: #a855f7;"></span>
                                    <small style="font-size: 10px;">ICE CREAM CAKES</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.hover-item {
    transition: all 0.2s ease;
    background: transparent;
}

.hover-item:hover {
    background: #f8f9fa !important;
    transform: translateX(5px);
}

/* Mobile responsive fixes */
@media (max-width: 767px) {
    .container-fluid {
        padding-left: 8px !important;
        padding-right: 8px !important;
    }
}
</style>

<!-- Chart.js Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
// Sales Statistics Line Chart
const salesCtx = document.getElementById('salesChart').getContext('2d');
const gradient = salesCtx.createLinearGradient(0, 0, 0, 400);
gradient.addColorStop(0, 'rgba(102, 126, 234, 0.4)');
gradient.addColorStop(1, 'rgba(118, 75, 162, 0.0)');

const salesChart = new Chart(salesCtx, {
    type: 'line',
    data: {
        labels: ['Apr 10', 'May 10', 'Jun 10', 'Jul 10', 'Aug 10', 'Sep 10', 'Oct 10', 'Nov 10', 'Dec 10', 'Jan 20', 'Feb 20'],
        datasets: [{
            label: 'Sales',
            data: [15000, 14500, 13800, 13200, 12800, 13500, 14200, 15800, 17200, 16800, 18500],
            borderColor: '#667eea',
            backgroundColor: gradient,
            borderWidth: 3,
            fill: true,
            tension: 0.4,
            pointRadius: 0,
            pointHoverRadius: 6,
            pointHoverBackgroundColor: '#667eea',
            pointHoverBorderColor: '#fff',
            pointHoverBorderWidth: 2
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                mode: 'index',
                intersect: false,
                backgroundColor: 'rgba(0,0,0,0.8)',
                padding: 12,
                cornerRadius: 8,
                callbacks: {
                    label: function(context) {
                        return '₹' + context.parsed.y.toLocaleString();
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: false,
                ticks: {
                    callback: function(value) {
                        return '₹' + (value/1000) + 'k';
                    }
                },
                grid: {
                    drawBorder: false,
                    color: 'rgba(0,0,0,0.05)'
                }
            },
            x: {
                grid: {
                    display: false
                }
            }
        }
    }
});

// Top Selling Items Pie Chart
const pieCtx = document.getElementById('pieChart').getContext('2d');
const pieChart = new Chart(pieCtx, {
    type: 'doughnut',
    data: {
        labels: ['Vanilla Scoops', 'Chocolate Cones', 'Sundaes', 'Milkshakes', 'Ice Cream Cakes'],
        datasets: [{
            data: [32, 28, 18, 12, 10],
            backgroundColor: [
                '#3b82f6',
                '#f97316',
                '#06b6d4',
                '#22c55e',
                '#a855f7'
            ],
            borderWidth: 4,
            borderColor: '#fff',
            hoverOffset: 15
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        cutout: '65%',
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                backgroundColor: 'rgba(0,0,0,0.8)',
                padding: 12,
                cornerRadius: 8,
                callbacks: {
                    label: function(context) {
                        return context.label + ': ' + context.parsed + '%';
                    }
                }
            }
        }
    }
});

// Stock Gauge Chart (Semi-circle)
const gaugeCtx = document.getElementById('stockGauge').getContext('2d');
const stockGauge = new Chart(gaugeCtx, {
    type: 'doughnut',
    data: {
        labels: ['Working Stock', 'Damage Stock'],
        datasets: [{
            data: [12800, 380],
            backgroundColor: [
                '#22c55e',
                '#ef4444'
            ],
            borderWidth: 0,
            circumference: 180,
            rotation: 270
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        aspectRatio: 2,
        cutout: '70%',
        plugins: {
            legend: {
                display: false
            },
            tooltip: {
                backgroundColor: 'rgba(0,0,0,0.8)',
                padding: 12,
                cornerRadius: 8,
                callbacks: {
                    label: function(context) {
                        return context.label + ': ' + context.parsed.toLocaleString();
                    }
                }
            }
        }
    }
});
</script>