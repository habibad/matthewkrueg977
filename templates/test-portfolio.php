<?php
/**
 * Template Name: Portfolio Template
 * 
 * Custom WordPress template for displaying user's token portfolio
 */

get_header(); ?>

<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Portfolio - NovaTools</title>
     
    <style>
        /* Add the same styles as you already have */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            min-height: 100vh;
            color: white;
        }

        /* Portfolio Page Styles (Same as before) */
        /* ... (Your existing CSS) ... */
         .header-banner {
            background: linear-gradient(90deg, #6366f1, #8b5cf6);
            padding: 12px 20px;
            text-align: center;
            font-size: 14px;
            position: relative;
        }

        .close-banner {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: white;
            font-size: 18px;
            cursor: pointer;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 40px;
            background: rgba(26, 26, 46, 0.9);
        }

        .logo {
            display: flex;
            align-items: center;
            font-size: 18px;
            font-weight: 600;
        }

        .logo::before {
            content: "🌙";
            margin-right: 8px;
        }

        .nav-links {
            display: flex;
            gap: 30px;
            list-style: none;
        }

        .nav-links a {
            color: #94a3b8;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: white;
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        .portfolio-header {
            margin-bottom: 40px;
        }

        .portfolio-header h1 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .portfolio-header p {
            color: #94a3b8;
            font-size: 16px;
        }

        .portfolio-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: rgba(30, 41, 59, 0.5);
            border-radius: 12px;
            padding: 24px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(51, 65, 85, 0.3);
        }

        .stat-label {
            color: #94a3b8;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .stat-value {
            font-size: 24px;
            font-weight: 700;
            color: white;
        }

        .portfolio-content {
            background: rgba(30, 41, 59, 0.5);
            border-radius: 12px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(51, 65, 85, 0.3);
            overflow: hidden;
        }

        .portfolio-empty {
            text-align: center;
            padding: 80px 20px;
        }

        .empty-icon {
            width: 80px;
            height: 80px;
            background: rgba(51, 65, 85, 0.5);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 32px;
        }

        .empty-title {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .empty-description {
            color: #94a3b8;
            margin-bottom: 24px;
        }

        .btn {
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s;
            border: none;
            font-size: 14px;
            display: inline-block;
        }

        .btn-primary {
            background: #3b82f6;
            color: white;
        }

        .btn-primary:hover {
            background: #2563eb;
        }

        .token-list {
            display: flex;
            flex-direction: column;
        }

        .token-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 24px;
            border-bottom: 1px solid rgba(51, 65, 85, 0.3);
            transition: background-color 0.3s;
        }

        .token-item:last-child {
            border-bottom: none;
        }

        .token-item:hover {
            background: rgba(51, 65, 85, 0.2);
        }

        .token-main {
            display: flex;
            align-items: center;
            gap: 16px;
            flex: 1;
        }

        .token-icon {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            overflow: hidden;
            flex-shrink: 0;
        }

        .token-icon img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        .token-info {
            flex: 1;
        }

        .token-name {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 4px;
        }

        .token-symbol {
            color: #94a3b8;
            font-size: 14px;
        }

        .token-details {
            display: flex;
            align-items: center;
            gap: 32px;
            flex-shrink: 0;
        }

        .token-detail {
            text-align: center;
        }

        .detail-label {
            color: #94a3b8;
            font-size: 12px;
            margin-bottom: 4px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .detail-value {
            font-size: 14px;
            font-weight: 600;
            color: white;
        }

        .token-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }

        .action-btn {
            padding: 8px 16px;
            border-radius: 6px;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.3s;
            border: none;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .action-btn-secondary {
            background: transparent;
            color: #94a3b8;
            border: 1px solid #374151;
        }

        .action-btn-secondary:hover {
            background: #374151;
            color: white;
        }

        .action-btn-primary {
            background: #3b82f6;
            color: white;
        }

        .action-btn-primary:hover {
            background: #2563eb;
        }

        .status-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-no-liquidity {
            background: rgba(245, 158, 11, 0.2);
            color: #f59e0b;
        }

        .status-with-liquidity {
            background: rgba(16, 185, 129, 0.2);
            color: #10b981;
        }

        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 40px;
            gap: 16px;
        }

        .pagination-btn {
            padding: 8px 16px;
            background: transparent;
            border: 1px solid #374151;
            border-radius: 6px;
            color: #94a3b8;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 14px;
        }

        .pagination-btn:hover:not(:disabled) {
            background: #374151;
            color: white;
        }

        .pagination-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .pagination-info {
            color: #94a3b8;
            font-size: 14px;
        }

        .footer {
            margin-top: 80px;
            padding: 40px 0;
            border-top: 1px solid rgba(51, 65, 85, 0.3);
            display: grid;
            grid-template-columns: 1fr auto auto;
            gap: 40px;
            align-items: start;
        }

        .footer-brand {
            display: flex;
            align-items: center;
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 16px;
        }

        .footer-brand::before {
            content: "🌙";
            margin-right: 8px;
        }

        .footer-description {
            color: #94a3b8;
            font-size: 14px;
            line-height: 1.6;
            max-width: 300px;
        }

        .footer-section h4 {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 16px;
        }

        .footer-links {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .footer-links a {
            color: #94a3b8;
            text-decoration: none;
            font-size: 14px;
            transition: color 0.3s;
        }

        .footer-links a:hover {
            color: white;
        }

        .footer-bottom {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid rgba(51, 65, 85, 0.3);
            text-align: center;
            color: #64748b;
            font-size: 14px;
        }

        .loading-state {
            text-align: center;
            padding: 40px 20px;
        }

        .loading-spinner {
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-top: 3px solid #3b82f6;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 0 auto 20px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .token-address {
            font-family: monospace;
            background: rgba(51, 65, 85, 0.3);
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 11px;
            color: #94a3b8;
            cursor: pointer;
            transition: all 0.3s;
        }

        .token-address:hover {
            background: rgba(51, 65, 85, 0.5);
            color: white;
        }

        @media (max-width: 768px) {
            .navbar {
                padding: 15px 20px;
            }
            
            .nav-links {
                display: none;
            }
            
            .container {
                padding: 20px 10px;
            }

            .portfolio-header h1 {
                font-size: 24px;
            }

            .portfolio-stats {
                grid-template-columns: 1fr;
            }

            .token-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 16px;
            }

            .token-details {
                gap: 16px;
                width: 100%;
                justify-content: space-between;
            }

            .token-actions {
                width: 100%;
                justify-content: flex-end;
            }

            .footer {
                grid-template-columns: 1fr;
                text-align: center;
                gap: 24px;
            }
        }

        
    </style>
</head>

<body>

    <!-- Header Banner -->
    <div class="header-banner">
        🎉 Limited Time Offer: Token creation is now FREE! Don't miss out on launching your project.
        <button class="close-banner" onclick="this.parentElement.style.display='none'">×</button>
    </div>

    <!-- Navigation -->
    <nav class="navbar">
        <div class="logo">NovaTools</div>
        <ul class="nav-links">
            <li><a href="#">Home</a></li>
            <li><a href="#">Create Token</a></li>
            <li><a href="#">Add Liquidity</a></li>
            <li><a href="#" class="active">Portfolio</a></li>
        </ul>
    </nav>

    <!-- Main Container -->
    <div class="container">
        <!-- Portfolio Header -->
        <div class="portfolio-header">
            <h1>Portfolio</h1>
            <p>Track your token holdings and performance</p>
        </div>

        <!-- Portfolio Stats -->
        <div class="portfolio-stats">
            <div class="stat-card">
                <div class="stat-label">Total Tokens</div>
                <div class="stat-value" id="totalTokens">0</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">With Liquidity</div>
                <div class="stat-value" id="withLiquidity">0</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total Value</div>
                <div class="stat-value" id="totalValue">$0.00</div>
            </div>
        </div>

        <!-- Portfolio Content -->
        <div class="portfolio-content">
            <!-- Loading State -->
            <div class="loading-state" id="loadingState" style="display: none;">
                <div class="loading-spinner"></div>
                <p>Loading your portfolio...</p>
            </div>

            <!-- Empty State -->
            <div class="portfolio-empty" id="emptyState">
                <div class="empty-icon">📊</div>
                <h2 class="empty-title">No tokens found</h2>
                <p class="empty-description">You haven't created any tokens yet. Start by creating your first SPL token.</p>
                <a href="/create-token" class="btn btn-primary">Create Your First Token</a>
            </div>

            <!-- Token List -->
            <div class="token-list" id="tokenList" style="display: none;">
                <!-- Tokens will be populated by JavaScript -->
            </div>
        </div>

        <!-- Pagination -->
        <div class="pagination" id="pagination" style="display: none;">
            <button class="pagination-btn" id="prevBtn" onclick="changePage(-1)">← Previous</button>
            <span class="pagination-info" id="pageInfo">Page 1 of 1</span>
            <button class="pagination-btn" id="nextBtn" onclick="changePage(1)">Next →</button>
        </div>
    </div>

    <!-- Footer -->
    <div class="container">
        <footer class="footer">
            <div>
                <div class="footer-brand">NovaTools</div>
                <p class="footer-description">
                    The most trusted platform for creating and managing SPL tokens on Solana with 
                    NovaTools. Deploy professional-grade tokens in seconds.
                </p>
            </div>
            <div class="footer-section">
                <h4>Resources</h4>
                <ul class="footer-links">
                    <li><a href="#">Terms of Service</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Security</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Community</h4>
                <ul class="footer-links">
                    <li><a href="#">Telegram</a></li>
                </ul>
            </div>
        </footer>
        <div class="footer-bottom">
            © 2025 NovaTools. All rights reserved.
        </div>
    </div>

    <script>
        let currentPage = 1;
        let tokensPerPage = 10;
        let allTokens = [];

        // Initialize portfolio
        document.addEventListener('DOMContentLoaded', function() {
            loadPortfolio();
        });

        function loadPortfolio() {
            const createdTokens = JSON.parse(localStorage.getItem('createdTokens')) || [];

            // If there are no tokens, display the empty state
            if (createdTokens.length === 0) {
                document.getElementById('emptyState').style.display = 'block';
                document.getElementById('tokenList').style.display = 'none';
                return;
            }

            // Hide empty state and show token list
            document.getElementById('emptyState').style.display = 'none';
            document.getElementById('tokenList').style.display = 'flex';

            // Clear any previous tokens displayed
            const tokenList = document.getElementById('tokenList');
            tokenList.innerHTML = '';

            // Loop through createdTokens and add them to the list
            createdTokens.forEach(token => {
                const tokenItem = document.createElement('div');
                tokenItem.className = 'token-item';

                tokenItem.innerHTML = `
                    <div class="token-main">
                        <div class="token-icon">
                            ${token.icon ? `<img src="${token.icon}" alt="${token.name}">` : token.symbol.charAt(0)}
                        </div>
                        <div class="token-info">
                            <div class="token-name">${token.name}</div>
                            <div class="token-symbol">${token.symbol}</div>
                        </div>
                    </div>

                    <div class="token-details">
                        <div class="token-detail">
                            <div class="detail-label">Total Supply</div>
                            <div class="detail-value">${formatNumber(token.totalSupply)}</div>
                        </div>
                        <div class="token-detail">
                            <div class="detail-label">Description</div>
                            <div class="detail-value">${token.description}</div>
                        </div>
                        <div class="token-detail">
                            <div class="detail-label">Address</div>
                            <div class="detail-value">
                                <div class="token-address" onclick="copyAddress('${token.address}')">
                                    ${token.address.substring(0, 8)}...${token.address.substring(token.address.length - 8)}
                                </div>
                            </div>
                        </div>
                    </div>
                `;

                tokenList.appendChild(tokenItem);
            });

            updateStats();
        }

        // Format numbers to make them readable
        function formatNumber(num) {
            return parseInt(num).toLocaleString();
        }

        // Copy address to clipboard
        function copyAddress(address) {
            navigator.clipboard.writeText(address).then(() => {
                alert('Address copied to clipboard!');
            }).catch(err => {
                console.error('Failed to copy address: ', err);
            });
        }

        function updateStats() {
            const totalTokens = allTokens.length;
            const withLiquidity = allTokens.filter(token => token.hasLiquidity).length;

            // Calculate total value (simplified - in real app would use actual token prices)
            const totalValue = allTokens.reduce((sum, token) => {
                if (token.hasLiquidity && token.liquidityAmount) {
                    return sum + parseFloat(token.liquidityAmount);
                }
                return sum;
            }, 0);

            document.getElementById('totalTokens').textContent = totalTokens;
            document.getElementById('withLiquidity').textContent = withLiquidity;
            document.getElementById('totalValue').textContent = totalValue > 0 ? `$${(totalValue * 100).toFixed(2)}` : '$0.00'; // Rough USD estimate
        }

        // Handle pagination
        function updatePagination() {
            const totalPages = Math.ceil(allTokens.length / tokensPerPage);

            document.getElementById('pageInfo').textContent = `Page ${currentPage} of ${totalPages}`;
            document.getElementById('prevBtn').disabled = currentPage === 1;
            document.getElementById('nextBtn').disabled = currentPage === totalPages;
        }

        function changePage(direction) {
            const totalPages = Math.ceil(allTokens.length / tokensPerPage);
            const newPage = currentPage + direction;

            if (newPage >= 1 && newPage <= totalPages) {
                currentPage = newPage;
                loadPortfolio();
            }
        }
    </script>

   
</body>
</html>

