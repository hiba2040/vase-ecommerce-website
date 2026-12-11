/* ================= Sidebar ================= */

function toggleSidebar() {
    const sidebar = document.getElementById("sidebar");
    const overlay = document.getElementById("overlay");

    if (sidebar) sidebar.classList.toggle("show");
    if (overlay) overlay.classList.toggle("show");
}

/* إغلاق عند الكبس برا */
const overlay = document.getElementById("overlay");
if (overlay) {
    overlay.addEventListener("click", function () {
        const sidebar = document.getElementById("sidebar");
        if (sidebar) sidebar.classList.remove("show");
        this.classList.remove("show");
    });
}const ctx = document.getElementById("ordersChart");

if (ctx) {
    const server = window.dashboardData?.ordersChart;

    const chartData = server && server.weekly && server.monthly && server.yearly
        ? server
        : {
            weekly:  { labels: ["Mon","Tue","Wed","Thu","Fri","Sat","Sun"], data: [1,2,0,3,2,1,0] },
            monthly: { labels: ["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"], data: [0,0,0,0,5,12,3,0,0,0,0,0] },
            yearly:  { labels: ["2021","2022","2023","2024","2025"], data: [10,25,40,55,60] }
        };

    // افتراضي خليها Monthly (زي تصميمك)
    let activeType = "monthly";

    const ordersChart = new Chart(ctx, {
        type: "line",
        data: {
            labels: chartData[activeType].labels,
            datasets: [{
                label: "Orders",
                data: chartData[activeType].data,
                borderColor: "#5da9c7",
                backgroundColor: "rgba(93,169,199,0.18)",
                fill: true,
                tension: 0.45,
                pointRadius: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false } },
                y: { beginAtZero: true }
            }
        }
    });

    // Tabs: لازم عندك spans مع data-type="weekly|monthly|yearly"
    const tabs = document.querySelectorAll(".chart-tabs span");
    if (tabs.length) {
        tabs.forEach(tab => {
            tab.addEventListener("click", () => {
                document.querySelector(".chart-tabs .active")?.classList.remove("active");
                tab.classList.add("active");

                const type = tab.dataset.type; // weekly/monthly/yearly
                if (!chartData[type]) return;

                ordersChart.data.labels = chartData[type].labels;
                ordersChart.data.datasets[0].data = chartData[type].data;
                ordersChart.update();
            });
        });
    }
}






const productsCtx = document.getElementById("productsChart");

if (productsCtx && window.dashboardData) {
    new Chart(productsCtx, {
        type: "doughnut",
        data: {
            labels: window.dashboardData.productSections,
            datasets: [{
                data: window.dashboardData.productCounts,
                backgroundColor: [
                    "#5da9c7",
                    "#6ed3cf",
                    "#f9c784",
                    "#ff8c94",
                    "#cdb4db",
                    "#90dbf4"
                ],
                borderWidth: 0
            }]
        },
        options: {
            cutout: "72%",
            plugins: {
                legend: {
                    position: "right",
                    labels: {
                        boxWidth: 12,
                        padding: 15
                    }
                }
            }
        }
    });
}


/* ================= Buttons Navigation ================= */

document.addEventListener("DOMContentLoaded", () => {

    const btnAddProduct = document.getElementById("btnAddProduct");
    const btnUsers = document.getElementById("btnUsers");
    const btnOrders = document.getElementById("btnOrders");

    if (btnAddProduct) {
        btnAddProduct.addEventListener("click", () => {
            window.location.href = "products.php#addProduct";
        });
    }

    if (btnUsers) {
        btnUsers.addEventListener("click", () => {
            window.location.href = "users.php#users-section";
        });
    }

    if (btnOrders) {
        btnOrders.addEventListener("click", () => {
            window.location.href = "orders.php#orders-table";
        });
    }

});
