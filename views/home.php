
<?php
ob_start();
?>

<!-- WELCOME SECTION -->
<div class="card border-0 shadow-sm mb-4"
     style="background: linear-gradient(135deg, #fce4ec, #f8bbd0);">

    <div class="card-body p-4 p-md-5">
        <div class="row align-items-center">

            <div class="col-md-8">

                <p class="text-uppercase mb-2"
                   style="letter-spacing: 2px; color: #ad1457;">
                    Welcome to SilkGlow Beauty
                </p>

                <h1 class="fw-bold mb-3" style="color: #880e4f;">
                    Beauty Begins with Care
                </h1>

                <p class="mb-4" style="color: #6d354b;">
                    Manage your products, inventory, customers, staff
                    and orders efficiently in one place.
                </p>

                <a href="<?= BASE_URL ?>productcontroller/index"
                   class="btn btn-dark me-2">
                    <i class="bi bi-box-seam me-1"></i>
                    Manage Products
                </a>

                <a href="<?= BASE_URL ?>ordercontroller/index"
                   class="btn btn-outline-dark">
                    <i class="bi bi-receipt me-1"></i>
                    View Orders
                </a>

            </div>

            <div class="col-md-4 text-center mt-4 mt-md-0">
                <i class="bi bi-bag-heart"
                   style="font-size: 120px; color: #ad1457;"></i>
            </div>

        </div>
    </div>
</div>


<!-- DASHBOARD OVERVIEW -->
<div class="mb-3">

    <h4 class="fw-bold">Dashboard Overview</h4>

    <p class="text-muted">
        Quick access to your back-office management modules.
    </p>

</div>


<div class="row g-4 mb-4">

    <?php
    $modules = [
        [
            'title' => 'Products',
            'description' => 'Manage product information, prices and brands.',
            'icon' => 'bi-box-seam',
            'color' => '#c2185b',
            'background' => '#fce4ec',
            'link' => 'productcontroller/index',
            'button' => 'Manage Products'
        ],
        [
            'title' => 'Customers',
            'description' => 'View and manage customer information.',
            'icon' => 'bi-people',
            'color' => '#7b1fa2',
            'background' => '#f3e5f5',
            'link' => 'customercontroller/index',
            'button' => 'Manage Customers'
        ],
        [
            'title' => 'Staffs',
            'description' => 'Manage staff details and contact information.',
            'icon' => 'bi-person-badge',
            'color' => '#1565c0',
            'background' => '#e3f2fd',
            'link' => 'staffcontroller/index',
            'button' => 'Manage Staffs'
        ],
        [
            'title' => 'Orders',
            'description' => 'View customer orders and manage order records.',
            'icon' => 'bi-receipt',
            'color' => '#2e7d32',
            'background' => '#e8f5e9',
            'link' => 'ordercontroller/index',
            'button' => 'Manage Orders'
        ]
    ];
    ?>

    <?php foreach ($modules as $module): ?>

        <div class="col-md-6 col-xl-3">

            <div class="card shadow-sm border-0 h-100">

                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center mb-3">

                        <div class="rounded p-3"
                             style="background-color: <?= $module['background'] ?>;">

                            <i class="bi <?= $module['icon'] ?> fs-3"
                               style="color: <?= $module['color'] ?>;"></i>

                        </div>

                        <i class="bi bi-arrow-up-right text-muted fs-5"></i>

                    </div>

                    <h5 class="fw-bold">
                        <?= htmlspecialchars($module['title']) ?>
                    </h5>

                    <p class="text-muted small">
                        <?= htmlspecialchars($module['description']) ?>
                    </p>

                    <a href="<?= BASE_URL . $module['link'] ?>"
                       class="text-decoration-none fw-semibold"
                       style="color: <?= $module['color'] ?>;">

                        <?= htmlspecialchars($module['button']) ?>
                        <i class="bi bi-arrow-right"></i>

                    </a>

                </div>

            </div>

        </div>

    <?php endforeach; ?>

</div>


<!-- AI BUSINESS ANALYSIS -->
<div class="mb-4">

    <h4 class="fw-bold">
        <i class="bi bi-robot me-2" style="color: #c2185b;"></i>
        AI Business Analysis
    </h4>

    <p class="text-muted">
        Business insights generated using Google Gemini AI
        based on actual database records.
    </p>

</div>


<div class="row g-4 mb-4">


    <!-- MONTHLY SALES TREND -->
    <div class="col-lg-6">

        <div class="card shadow-sm border-0 h-100">

            <div class="card-body p-4">

                <div class="d-flex align-items-center mb-4">

                    <div class="rounded-3 p-3 me-3"
                         style="background-color: #fce4ec;">

                        <i class="bi bi-graph-up-arrow fs-3"
                           style="color: #c2185b;"></i>

                    </div>

                    <div>

                        <h5 class="fw-bold mb-1">
                            Monthly Sales Trend
                        </h5>

                        <small class="text-muted">
                            Sales Performance Analysis
                        </small>

                    </div>

                </div>


                <?php if (!empty($monthlySales)): ?>


                    <!-- SALES CHART -->
                    <h6 class="fw-bold mb-3">
                        Monthly Sales Chart
                    </h6>

                    <div class="chart-container mb-4">

                        <canvas id="monthlySalesChart"></canvas>

                    </div>


                    <!-- SALES TABLE -->
                    <h6 class="fw-bold mb-3">
                        Monthly Sales Records
                    </h6>

                    <div class="table-responsive mb-4">

                        <table class="table table-sm table-hover align-middle">

                            <thead style="background-color: #fff0f5;">

                                <tr>
                                    <th>Month</th>
                                    <th class="text-end">Total Sales (RM)</th>
                                </tr>

                            </thead>

                            <tbody>

                                <?php foreach ($monthlySales as $sale): ?>

                                    <tr>

                                        <td>
                                            <?= htmlspecialchars($sale['sales_month']) ?>
                                        </td>

                                        <td class="text-end fw-semibold">
                                            RM <?= number_format(
                                                (float)$sale['total_sales'],
                                                2
                                            ) ?>
                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>


                    <!-- GEMINI SALES INSIGHTS -->
                    <div class="ai-insight-heading mb-3">

                        <i class="bi bi-stars me-2"></i>
                        Gemini AI Insights

                    </div>

                    <div class="ai-insight-box sales-insight">

                        <div class="ai-markdown"
                             data-markdown="<?= htmlspecialchars(
                                 $salesAnalysis ?? 'No analysis available.',
                                 ENT_QUOTES,
                                 'UTF-8'
                             ) ?>">
                        </div>

                    </div>


                <?php else: ?>

                    <div class="alert alert-info">

                        No sales data available for analysis.

                    </div>

                <?php endif; ?>

            </div>

        </div>

    </div>



    <!-- BEST-SELLING PRODUCTS -->
    <div class="col-lg-6">

        <div class="card shadow-sm border-0 h-100">

            <div class="card-body p-4">

                <div class="d-flex align-items-center mb-4">

                    <div class="rounded-3 p-3 me-3"
                         style="background-color: #f3e5f5;">

                        <i class="bi bi-trophy fs-3"
                           style="color: #7b1fa2;"></i>

                    </div>

                    <div>

                        <h5 class="fw-bold mb-1">
                            Best-Selling Products
                        </h5>

                        <small class="text-muted">
                            Product Performance Analysis
                        </small>

                    </div>

                </div>


                <?php if (!empty($bestSellingProducts)): ?>


                    <!-- PRODUCT CHART -->
                    <h6 class="fw-bold mb-3">
                        Best-Selling Products Chart
                    </h6>

                    <div class="chart-container product-chart mb-4">

                        <canvas id="bestSellingProductsChart"></canvas>

                    </div>


                    <!-- PRODUCT TABLE -->
                    <h6 class="fw-bold mb-3">
                        Product Sales Records
                    </h6>

                    <div class="table-responsive mb-4">

                        <table class="table table-sm table-hover align-middle">

                            <thead style="background-color: #f7efff;">

                                <tr>
                                    <th>Product</th>
                                    <th class="text-end">Quantity Sold</th>
                                </tr>

                            </thead>

                            <tbody>

                                <?php foreach ($bestSellingProducts as $product): ?>

                                    <tr>

                                        <td>
                                            <?= htmlspecialchars(
                                                $product['fld_product_name']
                                            ) ?>
                                        </td>

                                        <td class="text-end fw-semibold">

                                            <?= (int)$product['total_quantity'] ?>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>


                    <!-- GEMINI PRODUCT INSIGHTS -->
                    <div class="ai-insight-heading mb-3">

                        <i class="bi bi-stars me-2"></i>
                        Gemini AI Insights

                    </div>

                    <div class="ai-insight-box product-insight">

                        <div class="ai-markdown"
                             data-markdown="<?= htmlspecialchars(
                                 $productAnalysis ?? 'No analysis available.',
                                 ENT_QUOTES,
                                 'UTF-8'
                             ) ?>">
                        </div>

                    </div>


                <?php else: ?>

                    <div class="alert alert-info">

                        No product sales data available for analysis.

                    </div>

                <?php endif; ?>

            </div>

        </div>

    </div>

</div>


<!-- END AI BUSINESS ANALYSIS -->


<!-- FOOTER INFORMATION -->
<div class="card border-0 shadow-sm mb-4">

    <div class="card-body p-4">

        <div class="row align-items-center">

            <div class="col-auto">

                <i class="bi bi-stars fs-1"
                   style="color: #c2185b;"></i>

            </div>

            <div class="col">

                <h5 class="fw-bold mb-1">
                    Your Business, One Dashboard
                </h5>

                <p class="text-muted mb-0">
                    Keep your SilkGlow Beauty operations organised
                    with convenient access to every management module.
                </p>

            </div>

        </div>

    </div>

</div>



<!-- CUSTOM CSS -->
<style>

.chart-container {
    position: relative;
    width: 100%;
    height: 280px;
}

.product-chart {
    height: 350px;
}

.ai-insight-heading {
    color: #ad1457;
    font-weight: 700;
    font-size: 15px;
}

.ai-insight-box {
    padding: 20px;
    border-radius: 12px;
    font-size: 14px;
    line-height: 1.8;
    color: #495057;
}

.sales-insight {
    background: linear-gradient(135deg, #fff5f8, #fffafd);
    border: 1px solid #f8d7e3;
}

.product-insight {
    background: linear-gradient(135deg, #faf5ff, #fdfaff);
    border: 1px solid #eadcf8;
}

.ai-markdown h1,
.ai-markdown h2,
.ai-markdown h3 {
    font-size: 16px;
    font-weight: 700;
    color: #880e4f;
    margin-top: 20px;
    margin-bottom: 10px;
}

.ai-markdown h1:first-child,
.ai-markdown h2:first-child,
.ai-markdown h3:first-child {
    margin-top: 0;
}

.ai-markdown p {
    margin-bottom: 12px;
}

.ai-markdown strong {
    color: #880e4f;
    font-weight: 700;
}

.ai-markdown ul,
.ai-markdown ol {
    padding-left: 22px;
    margin-bottom: 15px;
}

.ai-markdown li {
    margin-bottom: 7px;
}

.ai-markdown hr {
    border-color: #e8cbd8;
    opacity: 0.7;
    margin: 18px 0;
}

</style>



<!-- CHART.JS LIBRARY -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- MARKED.JS LIBRARY -->
<script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>



<!-- JAVASCRIPT -->
<script>

document.addEventListener('DOMContentLoaded', function () {


    // =====================================
    // 1. MONTHLY SALES CHART
    // =====================================

    const salesLabels = <?= json_encode(
        array_column($monthlySales ?? [], 'sales_month'),
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
    ) ?>;

    const salesValues = <?= json_encode(
        array_map(
            'floatval',
            array_column($monthlySales ?? [], 'total_sales')
        ),
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
    ) ?>;


    const salesCanvas = document.getElementById('monthlySalesChart');


    if (salesCanvas && salesLabels.length > 0) {

        new Chart(salesCanvas, {

            type: 'bar',

            data: {

                labels: salesLabels,

                datasets: [{

                    label: 'Total Sales (RM)',

                    data: salesValues,

                    backgroundColor: '#f48fb1',

                    borderColor: '#c2185b',

                    borderWidth: 1,

                    borderRadius: 6

                }]

            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                plugins: {

                    legend: {
                        display: true,
                        position: 'top'
                    },

                    tooltip: {

                        callbacks: {

                            label: function(context) {

                                return 'RM ' +
                                    context.parsed.y.toFixed(2);

                            }

                        }

                    }

                },

                scales: {

                    y: {

                        beginAtZero: true,

                        title: {

                            display: true,

                            text: 'Sales (RM)'

                        }

                    },

                    x: {

                        title: {

                            display: true,

                            text: 'Month'

                        }

                    }

                }

            }

        });

    }



    // =====================================
    // 2. BEST-SELLING PRODUCTS CHART
    // =====================================

    const productLabels = <?= json_encode(
        array_column(
            $bestSellingProducts ?? [],
            'fld_product_name'
        ),
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
    ) ?>;


    const productValues = <?= json_encode(
        array_map(
            'intval',
            array_column(
                $bestSellingProducts ?? [],
                'total_quantity'
            )
        ),
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
    ) ?>;


    const productCanvas = document.getElementById(
        'bestSellingProductsChart'
    );


    if (productCanvas && productLabels.length > 0) {

        new Chart(productCanvas, {

            type: 'bar',

            data: {

                labels: productLabels,

                datasets: [{

                    label: 'Quantity Sold',

                    data: productValues,

                    backgroundColor: '#ce93d8',

                    borderColor: '#7b1fa2',

                    borderWidth: 1,

                    borderRadius: 6

                }]

            },

            options: {

                indexAxis: 'y',

                responsive: true,

                maintainAspectRatio: false,

                plugins: {

                    legend: {

                        display: true,

                        position: 'top'

                    }

                },

                scales: {

                    x: {

                        beginAtZero: true,

                        ticks: {

                            precision: 0

                        },

                        title: {

                            display: true,

                            text: 'Quantity Sold'

                        }

                    },

                    y: {

                        ticks: {

                            autoSkip: false

                        }

                    }

                }

            }

        });

    }



    // =====================================
    // 3. GEMINI MARKDOWN INSIGHTS
    // =====================================

    document.querySelectorAll('.ai-markdown').forEach(function(element) {

        const markdown = element.getAttribute('data-markdown') || '';

        if (typeof marked !== 'undefined') {

            element.innerHTML = marked.parse(markdown);

        } else {

            element.textContent = markdown;

        }

    });


});

</script>



<?php
$content = ob_get_clean();
require_once 'layout.php';
?>

