<?php
require __DIR__ . '/../backend/includes/auth.php';
require_admin_login();
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin Dashboard – Skatemandu</title>
    <link rel="stylesheet" href="/ecommerce/skatemandu/assets/css/style.css" />
</head>
<body>
<div class="page-shell">
    <header class="navbar">
        <div class="navbar-brand">🛹 Skatemandu Admin</div>
        <nav class="navbar-nav">
            <a href="index.php">Dashboard</a>
            <a href="products.php">Products</a>
            <a href="categories.php">Categories</a>
            <a href="orders.php">Orders</a>
            <a href="users.php">Users</a>
            <a href="/ecommerce/skatemandu/admin/logout.php">Logout</a>
        </nav>
    </header>
    <main class="section">
        <div class="section-header">
            <h1 class="section-title">Overview</h1>
        </div>
        
        <!-- Stats Cards -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem; margin-bottom: 2.5rem;">
            <div class="card-product" style="text-align: center; background: #ffffff; border: 1px solid #000000; padding: 1.75rem;">
                <h3 style="color: #000000; font-size: 0.875rem; margin-bottom: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em;">Total Orders</h3>
                <div style="font-size: 2.75rem; font-weight: 700; color: #000000; margin: 0.75rem 0; line-height: 1;" id="totalOrders" data-npr="0">0</div>
                <div style="font-size: 0.8rem; color: #666666; font-weight: 500;">All time orders</div>
            </div>
            <div class="card-product" style="text-align: center; background: #ffffff; border: 1px solid #000000; padding: 1.75rem;">
                <h3 style="color: #000000; font-size: 0.875rem; margin-bottom: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em;">Total Users</h3>
                <div style="font-size: 2.75rem; font-weight: 700; color: #000000; margin: 0.75rem 0; line-height: 1;" id="totalUsers" data-npr="0">0</div>
                <div style="font-size: 0.8rem; color: #666666; font-weight: 500;">Registered users</div>
            </div>
            <div class="card-product" style="text-align: center; background: #ffffff; border: 1px solid #000000; padding: 1.75rem;">
                <h3 style="color: #000000; font-size: 0.875rem; margin-bottom: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em;">Products</h3>
                <div style="font-size: 2.75rem; font-weight: 700; color: #000000; margin: 0.75rem 0; line-height: 1;" id="totalProducts" data-npr="0">0</div>
                <div style="font-size: 0.8rem; color: #666666; font-weight: 500;">Available products</div>
            </div>
            <div class="card-product" style="text-align: center; background: #ffffff; border: 1px solid #000000; padding: 1.75rem;">
                <h3 style="color: #000000; font-size: 0.875rem; margin-bottom: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em;">Total Revenue</h3>
                <div style="font-size: 2.75rem; font-weight: 700; color: #000000; margin: 0.75rem 0; line-height: 1;" id="totalRevenue" data-npr="0">रु 0</div>
                <div style="font-size: 0.8rem; color: #666666; font-weight: 500;">Total earnings</div>
            </div>
        </div>
        
        <!-- Charts Section -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 2.5rem;">
            <!-- Sales Chart -->
            <div class="card-product" style="height: 270px; background: #ffffff; border: 1px solid #000000; padding: 1.25rem;">
                <h3 style="margin-bottom: 1rem; color: #000000; font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em; font-size: 0.875rem;">Sales Trend (7 Days)</h3>
                <div style="height: 180px; position: relative;">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
            
            <!-- Payment Methods -->
            <div class="card-product" style="height: 270px; background: #ffffff; border: 1px solid #000000; padding: 1.25rem;">
                <h3 style="margin-bottom: 1rem; color: #000000; font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em; font-size: 0.875rem;">Payment Methods</h3>
                <div style="height: 180px; position: relative;">
                    <canvas id="paymentChart"></canvas>
                </div>
            </div>
        </div>
        
        <!-- Top Products & Recent Orders -->
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <!-- Top Products -->
            <div class="card-product" style="height: 270px; background: #ffffff; border: 1px solid #000000; padding: 1.25rem;">
                <h3 style="margin-bottom: 1rem; color: #000000; font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em; font-size: 0.875rem;">Top Products</h3>
                <div style="height: 180px; position: relative;">
                    <canvas id="topProductsChart"></canvas>
                </div>
            </div>
            
            <!-- Recent Orders -->
            <div class="card-product" style="background: #ffffff; border: 1px solid #000000; padding: 1.25rem;">
                <h3 style="margin-bottom: 1rem; color: #000000; font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em; font-size: 0.875rem;">Recent Orders</h3>
                <div id="recentOrders" style="max-height: 200px; overflow-y: auto;">
                    <p style="color: #666666; font-weight: 500;">Loading...</p>
                </div>
            </div>
        </div>
    </main>
    
    <!-- Chart.js Library -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <script>
    // Load analytics data
    async function loadAnalytics() {
        try {
            // First test simple API
            console.log('Testing simple API...');
            const testResponse = await fetch('/ecommerce/skatemandu/backend/handlers/test_api.php');
            console.log('Test response status:', testResponse.status);
            console.log('Test response headers:', testResponse.headers);
            
            if (!testResponse.ok) {
                throw new Error(`Test API HTTP error! status: ${testResponse.status}`);
            }
            
            const testData = await testResponse.json();
            console.log('Test data:', testData);
            
            // Now try the real analytics API
            console.log('Loading analytics API...');
            const overviewResponse = await fetch('/ecommerce/skatemandu/backend/handlers/analytics_api_v2.php?type=overview');
            console.log('Analytics response status:', overviewResponse.status);
            console.log('Analytics response headers:', overviewResponse.headers);
            
            // Get response text first to debug
            const responseText = await overviewResponse.text();
            console.log('Raw response text:', responseText);
            console.log('Response text length:', responseText.length);
            
            if (!responseText || responseText.length === 0) {
                document.getElementById('recentOrders').innerHTML = `<p style="color: #ef4444;">API returned empty response. Check browser console for details.</p>`;
                return;
            }
            
            // Try to parse as JSON, if fails show raw response
            let overviewData;
            try {
                overviewData = JSON.parse(responseText);
            } catch (e) {
                console.log('JSON parse failed, showing raw response:', responseText);
                document.getElementById('recentOrders').innerHTML = `<p style="color: #ef4444;">Invalid JSON response. Raw response: "${responseText}"</p>`;
                return;
            }
            
            if (overviewData.error) {
                console.error('Analytics API Error:', overviewData.error);
                document.getElementById('recentOrders').innerHTML = `<p style="color: #ef4444;">Error: ${overviewData.error}</p>`;
                return;
            }
            
            // Update stats cards
            const totalOrdersEl = document.getElementById('totalOrders');
            const totalUsersEl = document.getElementById('totalUsers');
            const totalProductsEl = document.getElementById('totalProducts');
            const totalRevenueEl = document.getElementById('totalRevenue');
            
            totalOrdersEl.textContent = overviewData.stats.totalOrders;
            totalOrdersEl.setAttribute('data-npr', overviewData.stats.totalOrders);
            
            totalUsersEl.textContent = overviewData.stats.totalUsers;
            totalUsersEl.setAttribute('data-npr', overviewData.stats.totalUsers);
            
            totalProductsEl.textContent = overviewData.stats.totalProducts;
            totalProductsEl.setAttribute('data-npr', overviewData.stats.totalProducts);
            
            totalRevenueEl.textContent = `रु ${overviewData.stats.totalRevenue}`;
            totalRevenueEl.setAttribute('data-npr', overviewData.stats.totalRevenue);
            
            // Update recent orders
            if (overviewData.recentOrders && overviewData.recentOrders.length > 0) {
                const recentOrdersHtml = overviewData.recentOrders.map(order => `
                    <div style="padding: 0.75rem 0; border-bottom: 1px solid #e5e7eb;">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <strong>#${order.id}</strong>
                                <div style="font-size: 0.875rem; color: #64748b;">${order.email}</div>
                            </div>
                            <div style="text-align: right;">
                                <div class="price-tag" data-npr="${order.total_amount_npr}"></div>
                                <span class="pill-soft">${order.status}</span>
                            </div>
                        </div>
                    </div>
                `).join('');
                document.getElementById('recentOrders').innerHTML = recentOrdersHtml;
            } else {
                document.getElementById('recentOrders').innerHTML = '<p style="color: #64748b;">No recent orders</p>';
            }
            
            // Load charts data
            await loadCharts();
            
        } catch (error) {
            console.error('Error loading analytics:', error);
            document.getElementById('recentOrders').innerHTML = `<p style="color: #ef4444;">Failed to load analytics: ${error.message}</p>`;
            
            // Show fallback message
            const cards = document.querySelectorAll('.price-tag');
            cards.forEach(card => {
                if (card.id && card.id !== 'totalRevenue') {
                    card.textContent = 'N/A';
                }
            });
        }
    }
    
    async function loadCharts() {
        try {
            // Sales Chart
            const salesResponse = await fetch('/ecommerce/skatemandu/backend/handlers/analytics_api_v2.php?type=sales_chart');
            if (salesResponse.ok) {
                const salesData = await salesResponse.json();
                if (!salesData.error) {
                    renderSalesChart(salesData);
                }
            }
        } catch (error) {
            console.error('Error loading sales chart:', error);
        }
        
        try {
            // Payment Methods Chart
            const paymentResponse = await fetch('/ecommerce/skatemandu/backend/handlers/analytics_api_v2.php?type=payment_methods');
            if (paymentResponse.ok) {
                const paymentData = await paymentResponse.json();
                if (!paymentData.error && paymentData.length > 0) {
                    renderPaymentChart(paymentData);
                }
            }
        } catch (error) {
            console.error('Error loading payment chart:', error);
        }
        
        try {
            // Top Products Chart
            const topProductsResponse = await fetch('/ecommerce/skatemandu/backend/handlers/analytics_api_v2.php?type=top_products');
            if (topProductsResponse.ok) {
                const topProductsData = await topProductsResponse.json();
                if (!topProductsData.error && topProductsData.length > 0) {
                    renderTopProductsChart(topProductsData);
                }
            }
        } catch (error) {
            console.error('Error loading top products chart:', error);
        }
    }
    
    function renderSalesChart(salesData) {
        const salesCtx = document.getElementById('salesChart').getContext('2d');
        new Chart(salesCtx, {
            type: 'bar',
            data: {
                labels: salesData.map(d => new Date(d.date).toLocaleDateString()),
                datasets: [{
                    label: 'Revenue (NPR)',
                    data: salesData.map(d => d.total),
                    backgroundColor: '#111827',
                    borderColor: '#000000',
                    borderWidth: 1,
                    borderRadius: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { 
                        display: false
                    }
                },
                scales: {
                    y: { 
                        beginAtZero: true,
                        grid: {
                            display: true,
                            color: 'rgba(0, 0, 0, 0.05)'
                        },
                        ticks: {
                            color: '#6b7280'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#6b7280'
                        }
                    }
                }
            }
        });
    }
    
    function renderPaymentChart(paymentData) {
        const paymentCtx = document.getElementById('paymentChart').getContext('2d');
        new Chart(paymentCtx, {
            type: 'doughnut',
            data: {
                labels: paymentData.map(d => d.payment_method.toUpperCase()),
                datasets: [{
                    data: paymentData.map(d => d.count),
                    backgroundColor: ['#3b82f6', '#10b981', '#f59e0b', '#ef4444']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    }
    
    function renderTopProductsChart(topProductsData) {
        const topProductsCtx = document.getElementById('topProductsChart').getContext('2d');
        new Chart(topProductsCtx, {
            type: 'bar',
            data: {
                labels: topProductsData.map(d => d.name),
                datasets: [{
                    label: 'Units Sold',
                    data: topProductsData.map(d => d.sold),
                    backgroundColor: '#3b82f6'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    }
    
    // Load analytics on page load
    loadAnalytics();
    </script>
</div>
</body>
</html>
