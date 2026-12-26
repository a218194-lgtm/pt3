
<?php

class DashboardController extends Controller {

    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    private function generateGeminiAnalysis($prompt, $data) {

        require_once 'config/gemini.php';

        $payload = [
            'contents' => [
                [
                    'parts' => [
                        [
                            'text' => $prompt . "\n\nActual database data:\n" .
                                      json_encode($data, JSON_PRETTY_PRINT)
                        ]
                    ]
                ]
            ],
            'generationConfig' => [
                'temperature' => 0.2
            ]
        ];

        $ch = curl_init(GEMINI_API_URL);

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'x-goog-api-key: ' . GEMINI_API_KEY
            ],
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_TIMEOUT => 60
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);

        curl_close($ch);

        if ($response === false || $error) {
    return 'cURL Error: ' . htmlspecialchars($error);
}

        $result = json_decode($response, true);

        
         if ($httpCode !== 200) {
    $errorMessage = $result['error']['message']
        ?? 'Unknown Gemini API error';

    return 'Gemini API Error (HTTP ' . $httpCode . '): '
        . htmlspecialchars($errorMessage);
}

        return $result['candidates'][0]['content']['parts'][0]['text']
            ?? 'No analysis was generated.';
    }

    public function index() {

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['staff']) ||
            $_SESSION['staff']['staff_role'] !== 'Admin') {
            http_response_code(403);
            exit('Access Denied');
        }

        // Monthly Sales Trend
        $sqlSales = "
            SELECT
                DATE_FORMAT(o.fld_order_date, '%Y-%m') AS sales_month,
                SUM(d.fld_order_detail_quantity * p.fld_product_price) AS total_sales
            FROM tbl_orders_a218194 o
            INNER JOIN tbl_orders_details_a218194 d
                ON o.fld_order_num = d.fld_order_num
            INNER JOIN tbl_products_a218194 p
                ON d.fld_product_num = p.fld_product_num
            GROUP BY DATE_FORMAT(o.fld_order_date, '%Y-%m')
            ORDER BY sales_month ASC
        ";

        $stmt = $this->db->prepare($sqlSales);
        $stmt->execute();
        $monthlySales = $stmt->fetchAll(PDO::FETCH_ASSOC);


        // Best-Selling Products
        $sqlProducts = "
            SELECT
                p.fld_product_num,
                p.fld_product_name,
                SUM(d.fld_order_detail_quantity) AS total_quantity
            FROM tbl_orders_details_a218194 d
            INNER JOIN tbl_products_a218194 p
                ON d.fld_product_num = p.fld_product_num
            GROUP BY p.fld_product_num, p.fld_product_name
            ORDER BY total_quantity DESC
        ";

        $stmt = $this->db->prepare($sqlProducts);
        $stmt->execute();
        $bestSellingProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);


        // Generate Sales Analysis
$salesAnalysis = $this->generateGeminiAnalysis(
    'You are a business data analyst for SilkGlow Beauty.

    Analyse the monthly sales trend using only the supplied data.

    IMPORTANT CURRENCY RULES:
    - All sales amounts are in Malaysian Ringgit (RM).
    - Always display currency using RM.
    - Never use $, USD or US dollars.
    - Do not convert the sales amounts into another currency.

    Identify:
    1. Highest sales month.
    2. Lowest sales month.
    3. Monthly sales comparison.
    4. Business insights and recommendations.

    Do not invent figures or reasons.
    If data is insufficient, state that clearly.
    Format the response with short headings and bullet points.',
    $monthlySales
);


        // Generate Product Analysis
        $productAnalysis = $this->generateGeminiAnalysis(
            'You are a business data analyst. Analyse the best-selling products using only the supplied data. Identify the products with the highest and lowest quantities sold and explain the product performance. Do not invent figures or product information. If data is insufficient, state that clearly. Format the response with short headings and bullet points.',
            $bestSellingProducts
        );


        $this->view('home', [
            'monthlySales' => $monthlySales,
            'bestSellingProducts' => $bestSellingProducts,
            'salesAnalysis' => $salesAnalysis,
            'productAnalysis' => $productAnalysis
        ]);
    }
}

?>
