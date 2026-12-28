<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require_once "../db.php";
$recentOrdersQuery = "
    SELECT
        o.id,
        o.user_id,
        o.total_items,
        o.total_price,
        o.payment_method,
        o.order_date,
        o.status,
        u.name AS customer_name
    FROM orders o
    LEFT JOIN users u ON o.user_id = u.id
    ORDER BY o.order_date DESC
    LIMIT 10
";

$recentOrdersResult = $conn->query($recentOrdersQuery);
if (!$recentOrdersResult) {
    die("Orders Query Error: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Seller Dashboard - Crochet Craft</title>

    <link rel="stylesheet" href="../css/style.css">

</head>

<body>

    <!-- ================= NAVBAR ================= -->

    <nav class="navbar">

        <div class="logo">
            🧶 Crochet Craft
        </div>

        <div class="nav-links">

            <a href="index.php">
                Home
            </a>

            <a href="products.php">
                Products
            </a>

            <a href="about.php">
                About
            </a>

            <a href="seller.php" class="active">
                Seller Dashboard
            </a>

        </div>

    </nav>


    <!-- ================= SELLER DASHBOARD ================= -->

    <section class="seller-dashboard">

        <!-- HEADER -->

        <div class="seller-header">

            <h1>
                Seller Dashboard 📊
            </h1>

            <p>
                Track your monthly sales, products, costs and profit.
            </p>

        </div>


        <!-- CURRENT MONTH -->

        <div class="seller-month">

            <h2 id="currentMonth">
                This Month
            </h2>

        </div>


        <!-- ================= SUMMARY CARDS ================= -->

        <div class="seller-cards">

            <!-- TOTAL ORDERS -->

            <div class="seller-card">

                <div class="seller-card-icon">
                    🛍️
                </div>

                <div>

                    <h3>
                        Total Orders
                    </h3>

                    <p id="sellerTotalOrders">
                        0
                    </p>

                </div>

            </div>


            <!-- PRODUCTS SOLD -->

            <div class="seller-card">

                <div class="seller-card-icon">
                    🧶
                </div>

                <div>

                    <h3>
                        Products Sold
                    </h3>

                    <p id="sellerProductsSold">
                        0
                    </p>

                </div>

            </div>


            <!-- TOTAL SALES -->

            <div class="seller-card">

                <div class="seller-card-icon">
                    💰
                </div>

                <div>

                    <h3>
                        Total Sales
                    </h3>

                    <p>
                        ₹<span id="sellerSales">0</span>
                    </p>

                </div>

            </div>


            <!-- MAKING COST -->

            <div class="seller-card">

                <div class="seller-card-icon">
                    🧵
                </div>

                <div>

                    <h3>
                        Making Cost
                    </h3>

                    <p>
                        ₹<span id="sellerCost">0</span>
                    </p>

                </div>

            </div>


            <!-- MARKETING COST -->

            <div class="seller-card">

                <div class="seller-card-icon">
                    📢
                </div>

                <div>

                    <h3>
                        Marketing Cost
                    </h3>

                    <p>
                        ₹<span id="sellerMarketingCost">0</span>
                    </p>

                </div>

            </div>


            <!-- NET PROFIT -->

            <div class="seller-card profit-card">

                <div class="seller-card-icon">
                    📈
                </div>

                <div>

                    <h3>
                        Net Profit
                    </h3>

                    <p>
                        ₹<span id="sellerProfit">0</span>
                    </p>

                </div>

            </div>

        </div>


        <!-- ================= MARKETING COST ================= -->

        <div class="seller-section">

            <h2>
                📢 Monthly Marketing Cost
            </h2>

            <p>
                Enter the total amount spent on advertising and promotion this month.
            </p>

            <div style="
                display:flex;
                gap:10px;
                align-items:center;
                margin-top:15px;
                flex-wrap:wrap;
            ">

                <input
                    type="number"
                    id="marketingCostInput"
                    placeholder="Enter marketing cost"
                    min="0"
                    step="1"
                    style="
                        padding:12px;
                        border:1px solid #ccc;
                        border-radius:8px;
                        width:220px;
                        font-size:16px;
                    "
                >

                <button
                    type="button"
                    id="saveMarketingCost"
                    style="
                        padding:12px 20px;
                        border:none;
                        border-radius:8px;
                        background:#B76E79;
                        color:white;
                        font-size:16px;
                        cursor:pointer;
                    "
                >
                    Save Marketing Cost
                </button>

            </div>

            <p
                id="marketingSaveMessage"
                style="
                    margin-top:10px;
                    font-weight:600;
                "
            ></p>

        </div>


        <!-- ================= PRODUCT PERFORMANCE ================= -->

        <div class="seller-section">

            <h2>
                Product Performance 🧶
            </h2>

            <div class="seller-table-container">

                <table class="seller-table">

                    <thead>

                        <tr>

                            <th>
                                Product
                            </th>

                            <th>
                                Quantity Sold
                            </th>

                            <th>
                                Sales
                            </th>

                            <th>
                                Making Cost
                            </th>

                            <th>
                                Profit
                            </th>

                        
                        <th>Order Status</th>
                        <th>Update Status</th>
                         </tr>
                    </thead>


                    <tbody id="productSalesBody">
                     <tbody id="recentOrdersBody">

                        <tr>

                            <td colspan="5">
                                No sales yet
                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </div>


        <!-- ================= RECENT ORDERS ================= -->

        <div class="seller-section">

            <h2>
                Recent Orders 📦
            </h2>

            <div class="seller-table-container">

                <table class="seller-table">

                    <thead>

                        <tr>

                            <th>
                                Order ID
                            </th>

                            <th>
                                Customer
                            </th>

                            <th>
                                Products
                            </th>

                            <th>
                                Total
                            </th>

                            <th>
                                Date
                            </th>
                            <th>
                                Order Status
                            </th>

                            <th>
                               Update Status
                             </th>

                        </tr>

                    </thead>


                    <tbody id="recentOrdersBody">

                        <tr>

                            <td colspan="7">
                                <?php
if ($recentOrdersResult && $recentOrdersResult->num_rows > 0) {
    while ($order = $recentOrdersResult->fetch_assoc()) {

        $orderId = (int)$order["id"];
        $customerName = htmlspecialchars(
            $order["customer_name"] ?? "Customer",
            ENT_QUOTES,
            "UTF-8"
        );

        $status = htmlspecialchars(
            $order["status"] ?? "Confirmed",
            ENT_QUOTES,
            "UTF-8"
        );

        $total = number_format(
            (float)$order["total_price"],
            2
        );

        $date = htmlspecialchars(
            $order["order_date"] ?? "-",
            ENT_QUOTES,
            "UTF-8"
        );

        $itemsQuery = $conn->prepare("
            SELECT p.name, oi.quantity
            FROM order_items oi
            LEFT JOIN products p ON oi.product_id = p.id
            WHERE oi.order_id = ?
        ");

        $itemsQuery->bind_param("i", $orderId);
        $itemsQuery->execute();
        $itemsResult = $itemsQuery->get_result();

        $productNames = [];

        while ($item = $itemsResult->fetch_assoc()) {
            $productNames[] =
                htmlspecialchars($item["name"] ?? "Product", ENT_QUOTES, "UTF-8")
                . " × " . (int)$item["quantity"];
        }

        $itemsQuery->close();

        $productsText = implode(", ", $productNames);

        echo "<tr>";
        echo "<td>{$orderId}</td>";
        echo "<td>{$customerName}</td>";
        echo "<td>{$productsText}</td>";
        echo "<td>₹{$total}</td>";
        echo "<td>{$date}</td>";
        
        echo "<td>{$status}</td>";

        echo '<td>
            <form method="post" action="update_order_status.php">
                <input type="hidden" name="order_id" value="' . $orderId . '">

                <select name="status" required>
                    <option value="Confirmed"' . ($status === "Confirmed" ? " selected" : "") . '>Confirmed</option>
                    <option value="Processing"' . ($status === "Processing" ? " selected" : "") . '>Processing</option>
                    <option value="Shipped"' . ($status === "Shipped" ? " selected" : "") . '>Shipped</option>
                    <option value="Out for Delivery"' . ($status === "Out for Delivery" ? " selected" : "") . '>Out for Delivery</option>
                    <option value="Delivered"' . ($status === "Delivered" ? " selected" : "") . '>Delivered</option>
                    <option value="Cancelled"' . ($status === "Cancelled" ? " selected" : "") . '>Cancelled</option>
                </select>

                <button type="submit">Update</button>
            </form>
        </td>';

        echo "</tr>";

    }
} else {
    echo '<tr><td colspan="7">No orders yet</td></tr>';
}
?>
                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </section>


    <!-- ================= FOOTER ================= -->

    <footer>

        <p>
            © 2026 Crochet Craft | Seller Dashboard
        </p>

    </footer>


    <!-- ================= MAIN WEBSITE JS ================= -->

    <script src="../js/script.js"></script>


    <!-- =====================================================
         SELLER DASHBOARD JAVASCRIPT
    ====================================================== -->

    <script>

        document.addEventListener("DOMContentLoaded", function () {

            console.log("Seller Dashboard Loaded");


            /* =====================================================
               ELEMENTS
            ===================================================== */

            const sellerTotalOrders =
                document.getElementById("sellerTotalOrders");

            const sellerProductsSold =
                document.getElementById("sellerProductsSold");

            const sellerSales =
                document.getElementById("sellerSales");

            const sellerCost =
                document.getElementById("sellerCost");

            const sellerMarketingCost =
                document.getElementById("sellerMarketingCost");

            const sellerProfit =
                document.getElementById("sellerProfit");

            const productSalesBody =
                document.getElementById("productSalesBody");

            const recentOrdersBody =
                document.getElementById("recentOrdersBody");

            const currentMonthElement =
                document.getElementById("currentMonth");

            const marketingCostInput =
                document.getElementById("marketingCostInput");

            const saveMarketingCost =
                document.getElementById("saveMarketingCost");

            const marketingSaveMessage =
                document.getElementById("marketingSaveMessage");


            /* =====================================================
               CURRENT DATE
            ===================================================== */

            const now = new Date();

            const currentMonth =
                now.getMonth();

            const currentYear =
                now.getFullYear();


            /* =====================================================
               CURRENT MONTH DISPLAY
            ===================================================== */

            if (currentMonthElement) {

                currentMonthElement.innerText =
                    now.toLocaleString("en-IN", {
                        month: "long",
                        year: "numeric"
                    });

            }


            /* =====================================================
               PRODUCT MAKING COSTS
               These are PER PRODUCT / PER UNIT costs.
            ===================================================== */

            const productMakingCosts = {

                "Handmade Flower": 150,

                "Pink Lily": 180,

                "Red Lily": 180,

                "Crochet Rose": 200,

                "Crochet Sunflower": 130,

                "Mini Teddy Bear": 130,

                "Mr Bean Teddy": 160,

                "Cute Teddy Bear": 145,

                "Seashell Bag": 400,

                "Lily Bag": 420,

                "Sunflower Keychain": 90,

                "Strawberry Keychain": 100

            };


            /* =====================================================
               MARKETING COST STORAGE
            ===================================================== */

            const marketingMonthKey =
                currentYear +
                "-" +
                String(currentMonth + 1).padStart(2, "0");


            let marketingCosts = {};

            try {

                marketingCosts =
                    JSON.parse(
                        localStorage.getItem(
                            "sellerMarketingCosts"
                        )
                    ) || {};

            }

            catch (error) {

                console.error(
                    "Marketing cost storage error:",
                    error
                );

                marketingCosts = {};

            }


            let currentMarketingCost =
                Number(
                    marketingCosts[marketingMonthKey]
                ) || 0;


            /* =====================================================
               SHOW SAVED MARKETING COST
            ===================================================== */

            if (marketingCostInput) {

                marketingCostInput.value =
                    currentMarketingCost;

            }


            if (sellerMarketingCost) {

                sellerMarketingCost.innerText =
                    currentMarketingCost.toLocaleString("en-IN");

            }


            /* =====================================================
               ORDER HISTORY
            ===================================================== */

            let orderHistory = [];

            try {

                orderHistory =
                    JSON.parse(
                        localStorage.getItem(
                            "orderHistory"
                        )
                    ) || [];

            }

            catch (error) {

                console.error(
                    "Order history error:",
                    error
                );

                orderHistory = [];

            }


            if (!Array.isArray(orderHistory)) {

                orderHistory = [];

            }


            console.log(
                "All Orders:",
                orderHistory
            );


            /* =====================================================
               CURRENT MONTH ORDERS
            ===================================================== */

            const monthlyOrders =
                orderHistory.filter(function (order) {

                    if (
                        !order ||
                        !order.orderDate
                    ) {

                        return false;

                    }


                    const orderDate =
                        new Date(
                            order.orderDate
                        );


                    if (
                        isNaN(
                            orderDate.getTime()
                        )
                    ) {

                        return false;

                    }


                    return (
                        orderDate.getMonth() === currentMonth &&
                        orderDate.getFullYear() === currentYear
                    );

                });


            console.log(
                "Current Month Orders:",
                monthlyOrders
            );


            /* =====================================================
               SUMMARY VARIABLES
            ===================================================== */

            let totalOrders =
                monthlyOrders.length;

            let productsSold =
                0;

            let totalSales =
                0;

            let totalMakingCost =
                0;


            /* =====================================================
               PRODUCT STATISTICS
            ===================================================== */

            const productStats = {};


            /* =====================================================
               PROCESS EACH ORDER
            ===================================================== */

            monthlyOrders.forEach(function (order) {


                /* ================= SALES ================= */

                const orderTotal =
                    Number(
                        order.totalPrice
                    ) || 0;


                totalSales +=
                    orderTotal;


                /* ================= PRODUCTS ================= */

                const products =
                    Array.isArray(
                        order.products
                    )
                        ? order.products
                        : [];


                products.forEach(function (product) {

                    if (!product) {

                        return;

                    }


                    const productName =
                        product.name ||
                        "Unknown Product";


                    const quantity =
                        Number(
                            product.quantity
                        ) || 0;


                    const sellingPrice =
                        Number(
                            product.price
                        ) || 0;


                    /*
                        Making cost is PER UNIT.

                        Example:

                        Pink Lily = ₹180
                        Quantity = 6

                        Total Making Cost =
                        ₹180 × 6
                        = ₹1080
                    */


                    let unitMakingCost =
                        productMakingCosts[
                            productName
                        ];


                    /*
                        If product is not in
                        the current cost list,
                        use the saved order cost.
                    */

                    if (
                        unitMakingCost === undefined
                    ) {

                        unitMakingCost =
                            Number(
                                product.makingCost
                            ) || 0;

                    }


                    /* ================= QUANTITY ================= */

                    productsSold +=
                        quantity;


                    /* ================= TOTAL SALES ================= */

                    const productTotalSales =
                        sellingPrice *
                        quantity;


                    /* ================= TOTAL MAKING COST ================= */

                    const productTotalMakingCost =
                        unitMakingCost *
                        quantity;


                    totalMakingCost +=
                        productTotalMakingCost;


                    /* ================= PRODUCT PROFIT ================= */

                    const productProfit =
                        productTotalSales -
                        productTotalMakingCost;


                    /* =================================================
                       CREATE PRODUCT RECORD
                    ================================================= */

                    if (
                        !productStats[
                            productName
                        ]
                    ) {

                        productStats[
                            productName
                        ] = {

                            quantity: 0,

                            sales: 0,

                            cost: 0,

                            profit: 0,

                            unitCost:
                                unitMakingCost

                        };

                    }


                    /* ================= ADD QUANTITY ================= */

                    productStats[
                        productName
                    ].quantity +=
                        quantity;


                    /* ================= ADD SALES ================= */

                    productStats[
                        productName
                    ].sales +=
                        productTotalSales;


                    /* ================= ADD MAKING COST ================= */

                    productStats[
                        productName
                    ].cost +=
                        productTotalMakingCost;


                    /* ================= ADD PROFIT ================= */

                    productStats[
                        productName
                    ].profit +=
                        productProfit;

                });

            });


            /* =====================================================
               NET PROFIT

               Sales
               - Total Making Cost
               - Marketing Cost
            ===================================================== */

            let totalProfit =
                totalSales -
                totalMakingCost -
                currentMarketingCost;


            /* =====================================================
               SUMMARY DISPLAY
            ===================================================== */

            if (sellerTotalOrders) {

                sellerTotalOrders.innerText =
                    totalOrders;

            }


            if (sellerProductsSold) {

                sellerProductsSold.innerText =
                    productsSold;

            }


            if (sellerSales) {

                sellerSales.innerText =
                    totalSales.toLocaleString("en-IN");

            }


            if (sellerCost) {

                sellerCost.innerText =
                    totalMakingCost.toLocaleString("en-IN");

            }


            if (sellerMarketingCost) {

                sellerMarketingCost.innerText =
                    currentMarketingCost.toLocaleString("en-IN");

            }


            if (sellerProfit) {

                sellerProfit.innerText =
                    totalProfit.toLocaleString("en-IN");

            }


            /* =====================================================
               SAVE MARKETING COST
            ===================================================== */

            if (saveMarketingCost) {

                saveMarketingCost.addEventListener(
                    "click",
                    function () {

                        const value =
                            marketingCostInput
                                ? marketingCostInput.value.trim()
                                : "";


                        const enteredCost =
                            value === ""
                                ? 0
                                : Number(value);


                        /* ================= VALIDATION ================= */

                        if (
                            !Number.isFinite(
                                enteredCost
                            ) ||
                            enteredCost < 0
                        ) {

                            if (
                                marketingSaveMessage
                            ) {

                                marketingSaveMessage.innerText =
                                    "⚠️ Please enter a valid amount.";

                                marketingSaveMessage.style.color =
                                    "#B00020";

                            }

                            return;

                        }


                        /* ================= SAVE ================= */

                        marketingCosts[
                            marketingMonthKey
                        ] =
                            enteredCost;


                        localStorage.setItem(
                            "sellerMarketingCosts",
                            JSON.stringify(
                                marketingCosts
                            )
                        );


                        currentMarketingCost =
                            enteredCost;


                        /* ================= UPDATE MARKETING CARD ================= */

                        if (
                            sellerMarketingCost
                        ) {

                            sellerMarketingCost.innerText =
                                currentMarketingCost
                                    .toLocaleString(
                                        "en-IN"
                                    );

                        }


                        /* ================= UPDATE NET PROFIT ================= */

                        totalProfit =
                            totalSales -
                            totalMakingCost -
                            currentMarketingCost;


                        if (sellerProfit) {

                            sellerProfit.innerText =
                                totalProfit
                                    .toLocaleString(
                                        "en-IN"
                                    );

                        }


                        /* ================= MESSAGE ================= */

                        if (
                            marketingSaveMessage
                        ) {

                            marketingSaveMessage.innerText =
                                "✅ Marketing Cost saved successfully!";

                            marketingSaveMessage.style.color =
                                "#4B8B5B";

                        }

                    }
                );

            }


            /* =====================================================
               PRODUCT PERFORMANCE TABLE
            ===================================================== */

            if (productSalesBody) {

                productSalesBody.innerHTML =
                    "";


                const productNames =
                    Object.keys(
                        productStats
                    );


                if (
                    productNames.length === 0
                ) {

                    productSalesBody.innerHTML = `

                        <tr>

                            <td colspan="5">
                                No sales this month
                            </td>

                        </tr>

                    `;

                }

                else {

                    productNames.forEach(
                        function (productName) {

                            const data =
                                productStats[
                                    productName
                                ];


                            const row =
                                document.createElement(
                                    "tr"
                                );


                            /*
                                data.cost is already:

                                unit making cost × quantity

                                So we DO NOT multiply it
                                again here.
                            */


                            row.innerHTML = `

                                <td>

                                    <strong>
                                        ${productName}
                                    </strong>

                                </td>

                                <td>
                                    ${data.quantity}
                                </td>

                                <td>
                                    ₹${data.sales.toLocaleString("en-IN")}
                                </td>

                                <td>
                                    ₹${data.cost.toLocaleString("en-IN")}
                                </td>

                                <td>
                                    ₹${data.profit.toLocaleString("en-IN")}
                                </td>

                            `;


                            productSalesBody.appendChild(
                                row
                            );

                        }
                    );

                }

            }


            /* =====================================================
               RECENT ORDERS
            ===================================================== */

            if (recentOrdersBody) {

                recentOrdersBody.innerHTML =
                    "";


                if (
                    orderHistory.length === 0
                ) {

                    recentOrdersBody.innerHTML = `

                        <tr>

                            <td colspan="5">
                                No orders yet
                            </td>

                        </tr>

                    `;

                }

                else {

                    const recentOrders =
                        [...orderHistory]
                            .sort(
                                function (a, b) {

                                    return (
                                        new Date(
                                            b.orderDate
                                        ) -
                                        new Date(
                                            a.orderDate
                                        )
                                    );

                                }
                            )
                            .slice(0, 10);


                    recentOrders.forEach(
                        function (
                            order,
                            index
                        ) {


                            /* ================= ORDER ID ================= */

                            const orderId =
                                order.orderId ||
                                "ORD-" +
                                String(
                                    orderHistory.length -
                                    index
                                ).padStart(
                                    4,
                                    "0"
                                );


                            /* ================= CUSTOMER ================= */

                            const customerName =
                                order.userName ||

                                (
                                    order.customer &&
                                    order.customer.fullName
                                ) ||

                                "Customer";


                            /* ================= PRODUCTS ================= */

                            const products =
                                Array.isArray(
                                    order.products
                                )
                                    ? order.products
                                    : [];


                            let productText =
                                "No products";


                            if (
                                products.length > 0
                            ) {

                                productText =
                                    products
                                        .map(
                                            function (
                                                product
                                            ) {

                                                return (

                                                    (
                                                        product.name ||
                                                        "Product"
                                                    ) +

                                                    " × " +

                                                    (
                                                        Number(
                                                            product.quantity
                                                        ) || 0
                                                    )

                                                );

                                            }
                                        )
                                        .join(
                                            ", "
                                        );

                            }


                            /* ================= TOTAL ================= */

                            const total =
                                Number(
                                    order.totalPrice
                                ) || 0;


                            /* ================= DATE ================= */

                            let orderDateText =
                                "-";


                            if (
                                order.orderDate
                            ) {

                                const date =
                                    new Date(
                                        order.orderDate
                                    );


                                if (
                                    !isNaN(
                                        date.getTime()
                                    )
                                ) {

                                    orderDateText =
                                        date.toLocaleDateString(
                                            "en-IN",
                                            {
                                                day:
                                                    "2-digit",

                                                month:
                                                    "short",

                                                year:
                                                    "numeric"
                                            }
                                        );

                                }

                            }


                            /* ================= ROW ================= */

                            const row =
                                document.createElement(
                                    "tr"
                                );


                            row.innerHTML = `

                                <td>
                                    ${orderId}
                                </td>

                                <td>
                                    ${customerName}
                                </td>

                                <td>
                                    ${productText}
                                </td>

                                <td>
                                    ₹${total.toLocaleString("en-IN")}
                                </td>

                                <td>
                                    ${orderDateText}
                                </td>

                            `;


                            recentOrdersBody.appendChild(
                                row
                            );

                        }
                    );

                }

            }


            /* =====================================================
               CONSOLE SUMMARY
            ===================================================== */

            console.log(
                "=============================="
            );

            console.log(
                "SELLER DASHBOARD SUMMARY"
            );

            console.log(
                "Total Orders:",
                totalOrders
            );

            console.log(
                "Products Sold:",
                productsSold
            );

            console.log(
                "Total Sales:",
                totalSales
            );

            console.log(
                "Total Making Cost:",
                totalMakingCost
            );

            console.log(
                "Marketing Cost:",
                currentMarketingCost
            );

            console.log(
                "Net Profit:",
                totalProfit
            );

            console.log(
                "=============================="
            );

        });

    </script>

</body>

</html>