<?php
/**
 * Template Name: Add Liquidity Template
 * 
 * Custom WordPress template for adding liquidity to tokens
 */

get_header(); ?>

<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add Liquidity - NovaTools</title>
     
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
            max-width: 800px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        .page-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .page-header h1 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 8px;
            color: white;
        }

        .page-header p {
            color: #9ca3af;
            font-size: 16px;
        }

        .form-container {
            background: #25262d;
            border-radius: 16px;
            border: 1px solid #2d2e36;
            padding: 32px;
            margin-bottom: 32px;
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 500;
            color: white;
            margin-bottom: 8px;
        }

        .form-input {
            width: 100%;
            padding: 12px 16px;
            background: #1a1b23;
            border: 1px solid #2d2e36;
            border-radius: 8px;
            color: white;
            font-size: 14px;
            transition: all 0.3s;
        }

        .form-input:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .form-input::placeholder {
            color: #6b7280;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .balance-info {
            text-align: right;
            font-size: 12px;
            color: #9ca3af;
            margin-top: 4px;
        }

        .balance-info .max-btn {
            color: #3b82f6;
            cursor: pointer;
            text-decoration: underline;
            margin-left: 8px;
        }

        .balance-info .max-btn:hover {
            color: #2563eb;
        }

        .boost-section {
            background: #1f2937;
            border: 1px solid #374151;
            border-radius: 8px;
            padding: 16px;
            margin-bottom: 24px;
        }

        .boost-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 8px;
        }

        .boost-title {
            font-size: 14px;
            font-weight: 500;
            color: white;
        }

        .boost-amount {
            color: #22c55e;
            font-size: 14px;
            font-weight: 600;
        }

        .boost-description {
            font-size: 12px;
            color: #9ca3af;
        }

        .price-breakdown {
            background: #1f2937;
            border: 1px solid #374151;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 24px;
        }

        .price-breakdown h3 {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 16px;
            color: white;
        }

        .price-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .price-row:last-child {
            margin-bottom: 0;
            padding-top: 12px;
            border-top: 1px solid #374151;
            font-weight: 600;
        }

        .price-label {
            color: #9ca3af;
            font-size: 14px;
        }

        .price-value {
            color: white;
            font-size: 14px;
            font-weight: 500;
        }

        .total-value {
            color: #3b82f6;
            font-size: 16px;
            font-weight: 700;
        }

        .submit-btn {
            width: 100%;
            padding: 16px;
            background: #3b82f6;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .submit-btn:hover:not(:disabled) {
            background: #2563eb;
        }

        .submit-btn:disabled {
            background: #374151;
            cursor: not-allowed;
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

            .form-container {
                padding: 24px;
            }

            .form-row {
                grid-template-columns: 1fr;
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
            <li><a href="/matthewkrueg/add-liquidity" class="active">Add Liquidity</a></li>
            <li><a href="/matthewkrueg/portfolio">Portfolio</a></li>
        </ul>
    </nav>

    <!-- Main Container -->
    <div class="container">
        <!-- Page Header -->
        <div class="page-header">
            <h1>Add Liquidity</h1>
            <p>Provide liquidity for your token on DEX</p>
        </div>

        <!-- Liquidity Form -->
        <div class="form-container">
            <form id="liquidityForm">
                <!-- Token Address -->
                <div class="form-group">
                    <label class="form-label">Token Address</label>
                    <input 
                        type="text" 
                        class="form-input" 
                        id="tokenAddress"
                        placeholder="LwiZR3QJ5fmcpLdisekQCgkuN8RXMqwPJqZe50.nova"
                        required
                    >
                </div>

                <!-- Token Info Row -->
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Token Name</label>
                        <input 
                            type="text" 
                            class="form-input" 
                            id="tokenName"
                            placeholder="MoonCamp"
                            readonly
                        >
                    </div>
                    <div class="form-group">
                        <label class="form-label">Token Symbol</label>
                        <input 
                            type="text" 
                            class="form-input" 
                            id="tokenSymbol"
                            placeholder="MCAT"
                            readonly
                        >
                    </div>
                </div>

                <!-- Base Token Amount -->
                <div class="form-group">
                    <label class="form-label">Base Token amount (MCAT)</label>
                    <input 
                        type="number" 
                        class="form-input" 
                        id="baseTokenAmount"
                        placeholder="0"
                        step="0.000001"
                    >
                    <div class="balance-info">
                        Balance: <span id="tokenBalance">1,000,000,000</span> 
                        <span class="max-btn" onclick="setMaxToken()">MAX</span>
                    </div>
                </div>

                <!-- Quote Token Amount -->
                <div class="form-group">
                    <label class="form-label">Quote Token amount (SOL)</label>
                    <input 
                        type="number" 
                        class="form-input" 
                        id="quoteTokenAmount"
                        placeholder="0.5"
                        step="0.000001"
                    >
                    <div class="balance-info">
                        Min: 0.3 SOL | Max: 100 SOL
                    </div>
                </div>

                <!-- Boost Token Visibility -->
                <div class="boost-section">
                    <div class="boost-header">
                        <span class="boost-title">Boost Token Visibility</span>
                        <span class="boost-amount">+0.15 SOL</span>
                    </div>
                    <p class="boost-description">
                        Increase your token's visibility on DEX platforms
                    </p>
                </div>

                <!-- Price Breakdown -->
                <div class="price-breakdown">
                    <h3>Price Breakdown</h3>
                    <div class="price-row">
                        <span class="price-label">Liquidity Pool</span>
                        <span class="price-value" id="liquidityPoolAmount">0.30 SOL</span>
                    </div>
                    <div class="price-row">
                        <span class="price-label total-value">Total</span>
                        <span class="price-value total-value" id="totalAmount">0.30 SOL</span>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="submit-btn" id="submitBtn">
                    Add Liquidity
                </button>
            </form>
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
        let selectedToken = null;

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            // Check if token address is provided in URL params
            const urlParams = new URLSearchParams(window.location.search);
            const tokenAddress = urlParams.get('token');
            
            if (tokenAddress) {
                document.getElementById('tokenAddress').value = tokenAddress;
                loadTokenInfo(tokenAddress);
            }

            // Add event listeners
            document.getElementById('tokenAddress').addEventListener('blur', handleTokenAddressChange);
            document.getElementById('baseTokenAmount').addEventListener('input', updatePriceBreakdown);
            document.getElementById('quoteTokenAmount').addEventListener('input', updatePriceBreakdown);
            document.getElementById('liquidityForm').addEventListener('submit', handleFormSubmit);
        });

        function handleTokenAddressChange(e) {
            const address = e.target.value.trim();
            if (address) {
                loadTokenInfo(address);
            }
        }

        function loadTokenInfo(address) {
            // Get tokens from localStorage
            const createdTokens = JSON.parse(localStorage.getItem('createdTokens')) || [];
            const token = createdTokens.find(t => t.address === address || t.name.toLowerCase().includes(address.toLowerCase()));

            if (token) {
                selectedToken = token;
                document.getElementById('tokenName').value = token.name;
                document.getElementById('tokenSymbol').value = token.symbol;
                document.getElementById('tokenBalance').textContent = formatNumber(token.totalSupply);
                
                // Update form labels
                const baseTokenLabel = document.querySelector('label[for="baseTokenAmount"]');
                baseTokenLabel.textContent = `Base Token amount (${token.symbol})`;
            } else {
                // If not found in created tokens, use default values
                selectedToken = null;
                document.getElementById('tokenName').value = 'MoonCamp';
                document.getElementById('tokenSymbol').value = 'MCAT';
                document.getElementById('tokenBalance').textContent = '1,000,000,000';
            }
        }

        function setMaxToken() {
            if (selectedToken) {
                document.getElementById('baseTokenAmount').value = selectedToken.totalSupply;
            } else {
                document.getElementById('baseTokenAmount').value = '1000000000';
            }
            updatePriceBreakdown();
        }

        function updatePriceBreakdown() {
            const quoteAmount = parseFloat(document.getElementById('quoteTokenAmount').value) || 0;
            const boostAmount = 0.15; // Fixed boost amount
            const totalAmount = quoteAmount + boostAmount;

            document.getElementById('liquidityPoolAmount').textContent = `${quoteAmount.toFixed(2)} SOL`;
            document.getElementById('totalAmount').textContent = `${totalAmount.toFixed(2)} SOL`;
        }

        function handleFormSubmit(e) {
            e.preventDefault();
            
            const formData = {
                tokenAddress: document.getElementById('tokenAddress').value,
                tokenName: document.getElementById('tokenName').value,
                tokenSymbol: document.getElementById('tokenSymbol').value,
                baseTokenAmount: document.getElementById('baseTokenAmount').value,
                quoteTokenAmount: document.getElementById('quoteTokenAmount').value,
                timestamp: new Date().toISOString()
            };

            // Validate form
            if (!formData.tokenAddress || !formData.baseTokenAmount || !formData.quoteTokenAmount) {
                alert('Please fill in all required fields.');
                return;
            }

            const quoteAmount = parseFloat(formData.quoteTokenAmount);
            if (quoteAmount < 0.3 || quoteAmount > 100) {
                alert('Quote token amount must be between 0.3 and 100 SOL.');
                return;
            }

            // Disable submit button
            const submitBtn = document.getElementById('submitBtn');
            submitBtn.disabled = true;
            submitBtn.textContent = 'Adding Liquidity...';

            // Simulate API call
            setTimeout(() => {
                // Update token in localStorage to mark it as having liquidity
                const createdTokens = JSON.parse(localStorage.getItem('createdTokens')) || [];
                const tokenIndex = createdTokens.findIndex(t => 
                    t.address === formData.tokenAddress || 
                    t.name.toLowerCase() === formData.tokenName.toLowerCase()
                );

                if (tokenIndex !== -1) {
                    createdTokens[tokenIndex].hasLiquidity = true;
                    createdTokens[tokenIndex].liquidityAmount = formData.quoteTokenAmount;
                    createdTokens[tokenIndex].liquidityDate = formData.timestamp;
                    localStorage.setItem('createdTokens', JSON.stringify(createdTokens));
                }

                // Save liquidity record
                const liquidityRecords = JSON.parse(localStorage.getItem('liquidityRecords')) || [];
                liquidityRecords.push(formData);
                localStorage.setItem('liquidityRecords', JSON.stringify(liquidityRecords));

                // Show success message
                alert('Liquidity added successfully!');

                // Redirect to portfolio
                window.location.href = '/portfolio';
            }, 2000);
        }

        function formatNumber(num) {
            return parseInt(num).toLocaleString();
        }
    </script>
</body>
</html>