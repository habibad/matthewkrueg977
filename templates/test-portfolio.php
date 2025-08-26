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
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #1a1b23;
            min-height: 100vh;
            color: white;
        }

        .header-banner {
            background: linear-gradient(90deg, #8b5cf6, #6366f1);
            padding: 12px 20px;
            text-align: center;
            font-size: 14px;
            position: relative;
            color: white;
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
            background: #1a1b23;
            border-bottom: 1px solid #2d2e36;
        }

        .logo {
            display: flex;
            align-items: center;
            font-size: 18px;
            font-weight: 600;
            color: white;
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
            color: #9ca3af;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
            padding: 8px 16px;
            border-radius: 6px;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: white;
            background: #2d2e36;
        }

        .container {
            max-width: 1200px;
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
            color: white;
        }

        .portfolio-header p {
            color: #9ca3af;
            font-size: 16px;
        }

        .portfolio-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: #25262d;
            border-radius: 12px;
            padding: 24px;
            border: 1px solid #2d2e36;
        }

        .stat-label {
            color: #9ca3af;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .stat-value {
            font-size: 24px;
            font-weight: 700;
            color: white;
        }

        .portfolio-content {
            background: #25262d;
            border-radius: 12px;
            border: 1px solid #2d2e36;
            overflow: hidden;
            min-height: 400px;
        }

        .portfolio-empty {
            text-align: center;
            padding: 80px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 400px;
        }

        .empty-icon {
            width: 80px;
            height: 80px;
            background: #2d2e36;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            font-size: 32px;
            color: #6b7280;
        }

        .empty-title {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 12px;
            color: white;
        }

        .empty-description {
            color: #9ca3af;
            margin-bottom: 24px;
            max-width: 400px;
            line-height: 1.5;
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
            border-bottom: 1px solid #2d2e36;
            transition: background-color 0.3s;
        }

        .token-item:last-child {
            border-bottom: none;
        }

        .token-item:hover {
            background: #2d2e36;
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
            font-weight: 600;
            color: white;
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
            color: white;
        }

        .token-symbol {
            color: #9ca3af;
            font-size: 14px;
            font-weight: 500;
        }

        .token-details {
            display: flex;
            align-items: center;
            gap: 40px;
            flex-shrink: 0;
            margin-right: 20px;
        }

        .token-detail {
            text-align: left;
            min-width: 120px;
        }

        .detail-label {
            color: #9ca3af;
            font-size: 12px;
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            gap: 4px;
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

        .liquidity-status {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 500;
            text-align: center;
            min-width: 120px;
        }

        .no-liquidity {
            background: rgba(139, 92, 246, 0.1);
            color: #8b5cf6;
            border: 1px solid rgba(139, 92, 246, 0.2);
        }

        .has-liquidity {
            background: rgba(34, 197, 94, 0.1);
            color: #22c55e;
            border: 1px solid rgba(34, 197, 94, 0.2);
        }

        .add-liquidity-btn {
            background: #3b82f6;
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .add-liquidity-btn:hover {
            background: #2563eb;
        }

        .footer {
            margin-top: 80px;
            padding: 40px 0;
            border-top: 1px solid #2d2e36;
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
            color: white;
        }

        .footer-brand::before {
            content: "🌙";
            margin-right: 8px;
        }

        .footer-description {
            color: #9ca3af;
            font-size: 14px;
            line-height: 1.6;
            max-width: 300px;
        }

        .footer-section h4 {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 16px;
            color: white;
        }

        .footer-links {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .footer-links a {
            color: #9ca3af;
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
            border-top: 1px solid #2d2e36;
            text-align: center;
            color: #6b7280;
            font-size: 14px;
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
                gap: 20px;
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
            <li><a href="/matthewkrueg/">Home</a></li>
            <li><a href="/matthewkrueg/create-token">Create Token</a></li>
            <li><a href="/matthewkrueg/add-liquidity">Add Liquidity</a></li>
            <li><a href="/matthewkrueg/portfolio" class="active">Portfolio</a></li>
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
            <!-- Empty State -->
            <div class="portfolio-empty" id="emptyState">
                <div class="empty-icon">🔍</div>
                <h2 class="empty-title">No tokens created</h2>
                <p class="empty-description">Create your first token to get started with liquidity management.</p>
                <a href="/create-token" class="btn btn-primary">Create a Token</a>
            </div>

            <!-- Token List -->
            <div class="token-list" id="tokenList" style="display: none;">
                <!-- Tokens will be populated by JavaScript -->
            </div>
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
        // Initialize portfolio
        document.addEventListener('DOMContentLoaded', function() {
            loadPortfolio();
        });

        function loadPortfolio() {
            const createdTokens = JSON.parse(localStorage.getItem('createdTokens')) || [];

            // If there are no tokens, display the empty state
            if (createdTokens.length === 0) {
                document.getElementById('emptyState').style.display = 'flex';
                document.getElementById('tokenList').style.display = 'none';
                updateStats();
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
                const hasLiquidity = token.hasLiquidity || false;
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
                            <div class="detail-label">🪙 Total Supply</div>
                            <div class="detail-value">${formatNumber(token.totalSupply)}</div>
                        </div>
                        <div class="token-detail">
                            <div class="detail-label">📊 Decimals</div>
                            <div class="detail-value">${token.decimals || 9}</div>
                        </div>
                    </div>

                    <div class="token-actions">
                        <div class="liquidity-status ${hasLiquidity ? 'has-liquidity' : 'no-liquidity'}">
                            ${hasLiquidity ? 'Liquidity Added' : 'No liquidity added yet.'}
                        </div>
                        ${!hasLiquidity ? `<a href="/matthewkrueg/add-liquidity?token=${token.address || ''}" class="add-liquidity-btn">Add Liquidity</a>` : ''}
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

        function updateStats() {
            const createdTokens = JSON.parse(localStorage.getItem('createdTokens')) || [];
            const totalTokens = createdTokens.length;
            const withLiquidity = createdTokens.filter(token => token.hasLiquidity).length;

            // Calculate total value (simplified - in real app would use actual token prices)
            const totalValue = createdTokens.reduce((sum, token) => {
                if (token.hasLiquidity && token.liquidityAmount) {
                    return sum + parseFloat(token.liquidityAmount);
                }
                return sum;
            }, 0);

            document.getElementById('totalTokens').textContent = totalTokens;
            document.getElementById('withLiquidity').textContent = withLiquidity;
            document.getElementById('totalValue').textContent = totalValue > 0 ? `$${(totalValue * 100).toFixed(2)}` : '$0.00';
        }
    </script>
</body>
</html>