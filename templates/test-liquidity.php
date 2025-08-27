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
        content: "";
        display: inline-block;
        width: 30px;
        /* size it */
        height: 30px;
        margin-right: 8px;
        background: url("http://localhost/matthewkrueg/wp-content/uploads/2025/08/10_161.webp") no-repeat center/contain;
        vertical-align: -2px;
        /* optional tweak */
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

    .boost-description {
        font-size: 12px;
        color: #9ca3af;
    }

    /* Toggle */
    .toggle {
        width: 44px;
        height: 24px;
        background: #374151;
        border-radius: 9999px;
        position: relative;
        cursor: pointer;
        transition: background .2s;
    }

    .toggle .knob {
        position: absolute;
        top: 2px;
        left: 2px;
        width: 20px;
        height: 20px;
        background: #fff;
        border-radius: 9999px;
        transition: transform .2s;
    }

    .toggle.active {
        background: #22c55e;
    }

    .toggle.active .knob {
        transform: translateX(20px);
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

    /* Payment modal (copied style from Create Token template for parity) */
    .payment-modal {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, .8);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 1000;
    }

    .payment-content {
        background: rgba(24, 24, 27, 0.95);
        max-width: 600px;
        width: 100%;
        padding: 30px;
        border-radius: 16px;
        border: 1px solid rgba(63, 63, 70, 1);
    }

    .payment-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 30px;
    }

    .payment-header h2 {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 18px;
        margin: 0;
    }

    .payment-logo {
        width: 32px;
        height: 32px;
        background: white;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: black;
        font-weight: bold;
        font-size: 14px;
    }

    .refresh-icon {
        width: 24px;
        height: 24px;
        color: #94a3b8;
        cursor: pointer;
        transition: color .3s;
    }

    .refresh-icon:hover {
        color: white;
    }

    .payment-amount {
        text-align: left;
        margin-bottom: 20px;
    }

    .payment-amount-label {
        color: #94a3b8;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .payment-amount-value {
        font-size: 32px;
        font-weight: 700;
        color: white;
        margin-bottom: 8px;
    }

    .expiration-time {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #10b981;
        font-size: 14px;
        margin-bottom: 24px;
    }

    .expiration-dot {
        width: 8px;
        height: 8px;
        background: #10b981;
        border-radius: 50%;
    }

    .countdown-timer {
        font-weight: 600;
        color: #10b981;
    }

    .payment-field {
        margin-bottom: 20px;
        text-align: left;
    }

    .payment-field label {
        display: block;
        color: #94a3b8;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .payment-select {
        width: 100%;
        padding: 16px;
        background: rgba(39, 39, 42, 1);
        border: 1px solid rgba(63, 63, 70, 1);
        border-radius: 12px;
        color: white;
        font-size: 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        cursor: pointer;
        transition: border-color .3s;
    }

    .payment-select:hover {
        border-color: #6366f1;
    }

    .currency-option {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .currency-icon {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: linear-gradient(45deg, #9945FF, #14F195);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
        font-size: 12px;
    }

    .network-badge {
        background: rgba(156, 163, 175, .2);
        color: #9CA3AF;
        padding: 4px 8px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
    }

    .payment-btn {
        width: 100%;
        padding: 16px;
        background: #22c55e;
        color: white;
        border: none;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: background .3s;
        margin-bottom: 16px;
    }

    .payment-btn:hover {
        background: #16a34a;
    }

    .payment-btn:disabled {
        background: #374151;
        cursor: not-allowed;
    }

    .payment-footer {
        text-align: center;
        font-size: 12px;
        color: #6b7280;
    }

    .payment-footer a {
        color: #6366f1;
        text-decoration: none;
    }

    .payment-footer a:hover {
        text-decoration: underline;
    }

    .loading-spinner {
        border: 3px solid rgba(255, 255, 255, .3);
        border-top: 3px solid #3b82f6;
        border-radius: 50%;
        width: 24px;
        height: 24px;
        animation: spin 1s linear infinite;
        display: inline-block;
        margin-right: 8px;
    }

    div#transactionFields {
        flex-direction: column;
    }

    input,
    textarea,
    select {
        width: 100%;
        padding: 12px 16px;
        background: rgba(51, 65, 85, 0.5);
        border: 1px solid rgba(71, 85, 105, 0.5);
        border-radius: 8px;
        color: white;
        font-size: 14px;
        transition: border-color 0.3s;
    }

    @keyframes spin {
        0% {
            transform: rotate(0)
        }

        100% {
            transform: rotate(360deg)
        }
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
        content: "";
        display: inline-block;
        width: 20px;
        /* size it */
        height: 20px;
        margin-right: 8px;
        background: url("http://localhost/matthewkrueg/wp-content/uploads/2025/08/10_161.webp") no-repeat center/contain;
        vertical-align: -2px;
        /* optional tweak */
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
        <a href="/">
            <div class="logo">NovaTool</div>
        </a>
        <ul class="nav-links">
            <li><a href="/">Home</a></li>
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
                    <label class="form-label" for="tokenAddress">Token Address</label>
                    <input type="text" class="form-input" id="tokenAddress"
                        placeholder="LwiZR3QJ5fmcpLdisekQCgkuN8RXMqwPJqZe50.nova" required>
                </div>

                <!-- Token Info Row -->
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="tokenName">Token Name</label>
                        <input type="text" class="form-input" id="tokenName" placeholder="MoonCamp" readonly>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="tokenSymbol">Token Symbol</label>
                        <input type="text" class="form-input" id="tokenSymbol" placeholder="MCAT" readonly>
                    </div>
                </div>

                <!-- Base Token Amount -->
                <div class="form-group">
                    <label class="form-label" for="baseTokenAmount">Base Token amount (MCAT)</label>
                    <input type="number" class="form-input" id="baseTokenAmount" placeholder="0" step="0.000001">
                    <div class="balance-info">
                        Balance: <span id="tokenBalance">1,000,000,000</span>
                        <span class="max-btn" onclick="setMaxToken()">MAX</span>
                    </div>
                </div>

                <!-- Quote Token Amount -->
                <div class="form-group">
                    <label class="form-label" for="quoteTokenAmount">Quote Token amount (SOL)</label>
                    <input type="number" class="form-input" id="quoteTokenAmount" placeholder="0.5" step="0.000001">
                    <div class="balance-info">Min: 0.3 SOL | Max: 100 SOL</div>
                </div>

                <!-- Boost Token Visibility (toggle) -->
                <div class="boost-section">
                    <div class="boost-header">
                        <span class="boost-title">Boost Token Visibility</span>
                        <div id="boostToggle" class="toggle" role="switch" aria-checked="false" tabindex="0">
                            <div class="knob"></div>
                        </div>
                    </div>
                    <p class="boost-description">Increase your token's visibility on DEX platforms (adds 0.15 SOL when
                        enabled).</p>
                </div>

                <!-- Price Breakdown -->
                <div class="price-breakdown">
                    <h3>Price Breakdown</h3>
                    <div class="price-row">
                        <span class="price-label">Liquidity Pool</span>
                        <span class="price-value" id="liquidityPoolAmount">0.00 SOL</span>
                    </div>
                    <div class="price-row" id="boostRow" style="display:none;">
                        <span class="price-label">Boost Visibility</span>
                        <span class="price-value" id="boostAmountValue">0.15 SOL</span>
                    </div>
                    <div class="price-row">
                        <span class="price-label total-value">Total</span>
                        <span class="price-value total-value" id="totalAmount">0.00 SOL</span>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="submit-btn" id="submitBtn">Add Liquidity</button>
            </form>
        </div>
    </div>

    <!-- PAYMENT MODAL (same structure/UX as Create Token template) -->
    <div class="payment-modal" id="paymentModal">
        <div class="payment-content">
            <div class="payment-header">
                <h2>
                    <div class="payment-logo">🔒</div>
                    SecPay
                </h2>
                <div class="refresh-icon" onclick="refreshPayment()">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8" />
                        <path d="M21 3v5h-5" />
                        <path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16" />
                        <path d="M3 21v-5h5" />
                    </svg>
                </div>
            </div>

            <div class="payment-amount">
                <div class="payment-amount-label">Payment amount</div>
                <div class="payment-amount-value" id="paymentAmount">0.000000 SOL</div>
            </div>

            <div class="expiration-time">
                <div class="expiration-dot"></div>
                <span>Expiration time</span>
                <span class="countdown-timer" id="countdownTimer">15:00</span>
            </div>

            <div id="currencyNetworkFields">
                <div class="payment-field">
                    <label>Select currency</label>
                    <div class="payment-select">
                        <div class="currency-option">
                            <div class="currency-icon">≡</div>
                            <span>SOL</span>
                        </div>
                    </div>
                </div>

                <div class="payment-field">
                    <label>Select network</label>
                    <div class="payment-select">
                        <span class="network-badge">Mainnet</span>
                    </div>
                </div>
            </div>

            <div id="transactionFields" style="display:none; flex-direction: column;">
                <div class="payment-field">
                    <label>Send to this address</label>
                    <input type="text" readonly value="eDW9M9S6tRXjARrf3bTvY25tp1jQBximxuLHDGtox6f"
                        onclick="this.select()" />
                </div>

                <div class="payment-field">
                    <label>Paste your transaction signature</label>
                    <input type="text" placeholder="Transaction signature" />
                </div>
            </div>

            <button class="payment-btn" onclick="processPayment()">Proceed to the payment</button>

            <div class="payment-footer">
                <div style="margin-bottom: 8px;">🔒 Encrypted & Secure Payment</div>
                <div>By paying you agree to our <a href="#">terms of service</a></div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="container">
        <footer class="footer">
            <div>
                <a href="/">
                    <div class="footer-brand">NovaTool</div>
                </a>
                <p class="footer-description">
                    The most trusted platform for creating and managing SPL tokens on Solana with
                    NovaTools. Deploy professional-grade tokens in seconds.
                </p>
            </div>
            <div class="footer-section">
                <h4>Resources</h4>
                <ul class="footer-links">
                    <li><a href="/terms">Terms of Service</a></li>
                    <li><a href="/privacy-policy">Privacy Policy</a></li>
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
    let boostEnabled = false; // default OFF
    const BOOST_COST = 0.15;

    // Initialize page
    document.addEventListener('DOMContentLoaded', function() {
        const urlParams = new URLSearchParams(window.location.search);
        const addr = urlParams.get('token');
        if (addr) {
            document.getElementById('tokenAddress').value = addr;
            loadTokenInfo(addr);
        }

        document.getElementById('tokenAddress').addEventListener('blur', handleTokenAddressChange);
        document.getElementById('baseTokenAmount').addEventListener('input', updatePriceBreakdown);
        document.getElementById('quoteTokenAmount').addEventListener('input', updatePriceBreakdown);
        document.getElementById('liquidityForm').addEventListener('submit', handleFormSubmit);

        // Boost toggle handlers
        const boostToggle = document.getElementById('boostToggle');
        const toggleBoost = () => {
            boostEnabled = !boostEnabled;
            boostToggle.classList.toggle('active', boostEnabled);
            boostToggle.setAttribute('aria-checked', boostEnabled ? 'true' : 'false');
            updatePriceBreakdown();
        };
        boostToggle.addEventListener('click', toggleBoost);
        boostToggle.addEventListener('keydown', (e) => {
            if (e.key === ' ' || e.key === 'Enter') {
                e.preventDefault();
                toggleBoost();
            }
        });

        // Initial calc
        updatePriceBreakdown();
    });

    function handleTokenAddressChange(e) {
        const address = e.target.value.trim();
        if (address) loadTokenInfo(address);
    }

    function loadTokenInfo(address) {
        const createdTokens = JSON.parse(localStorage.getItem('createdTokens')) || [];
        const token = createdTokens.find(t => t.address === address);

        if (token) {
            selectedToken = token;
            document.getElementById('tokenName').value = token.name;
            document.getElementById('tokenSymbol').value = token.symbol;
            document.getElementById('tokenBalance').textContent = formatNumber(token.totalSupply);

            // Update base token label
            const baseTokenLabel = document.querySelector('label.form-label[for="baseTokenAmount"]');
            if (baseTokenLabel) baseTokenLabel.textContent = `Base Token amount (${token.symbol})`;
        } else {
            selectedToken = null;
            document.getElementById('tokenName').value = '';
            document.getElementById('tokenSymbol').value = '';
            document.getElementById('tokenBalance').textContent = '0';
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
        const boostAmount = boostEnabled ? BOOST_COST : 0;
        const totalAmount = quoteAmount + boostAmount;

        // Liquidity Pool mirrors Quote Token amount
        document.getElementById('liquidityPoolAmount').textContent = `${quoteAmount.toFixed(2)} SOL`;

        // Boost row toggle
        const boostRow = document.getElementById('boostRow');
        boostRow.style.display = boostEnabled ? 'flex' : 'none';
        if (boostEnabled) document.getElementById('boostAmountValue').textContent = `${BOOST_COST.toFixed(2)} SOL`;

        // Total
        document.getElementById('totalAmount').textContent = `${totalAmount.toFixed(2)} SOL`;
    }

    function handleFormSubmit(e) {
        e.preventDefault();

        const tokenAddress = document.getElementById('tokenAddress').value.trim();
        const baseAmount = document.getElementById('baseTokenAmount').value;
        const quoteAmountStr = document.getElementById('quoteTokenAmount').value;
        const quoteAmount = parseFloat(quoteAmountStr) || 0;

        if (!tokenAddress || !baseAmount || !quoteAmountStr) {
            alert('Please fill in all required fields.');
            return;
        }

        if (quoteAmount < 0.3 || quoteAmount > 100) {
            alert('Quote token amount must be between 0.3 and 100 SOL.');
            return;
        }

        const totalAmount = quoteAmount + (boostEnabled ? BOOST_COST : 0);

        // If total > 0, show payment modal FIRST (same behavior as Create Token template)
        if (totalAmount > 0) {
            showPaymentModal(totalAmount);
            return; // stop normal flow here (awaiting payment)
        }

        // Fallback: if somehow zero, proceed (will rarely happen due to min)
        finalizeLiquidity(quoteAmountStr);
    }

    /* ===== Payment modal logic (parity with Create Token template) ===== */
    function showPaymentModal(amount) {
        document.getElementById('paymentAmount').textContent = `${Number(amount).toFixed(6)} SOL`;
        startPaymentCountdown();
        openPaymentModal();
    }

    function openPaymentModal() {
        const modal = document.getElementById('paymentModal');
        modal.style.display = 'flex';
        resetPaymentModal();
    }

    function closePaymentModal() {
        document.getElementById('paymentModal').style.display = 'none';
        resetPaymentModal();
        if (window.paymentCountdown) clearInterval(window.paymentCountdown);
    }

    function resetPaymentModal() {
        document.getElementById("currencyNetworkFields").style.display = "block";
        document.getElementById("transactionFields").style.display = "none";
        const paymentBtn = document.querySelector('.payment-btn');
        paymentBtn.innerHTML = 'Proceed to the payment';
        paymentBtn.disabled = false;
        document.getElementById('countdownTimer').textContent = '15:00';
    }

    function processPayment() {
        const paymentBtn = document.querySelector('.payment-btn');
        document.getElementById("currencyNetworkFields").style.display = "none";
        document.getElementById("transactionFields").style.display = "flex";
        paymentBtn.innerHTML = '<div class="loading-spinner"></div>Processing Payment...';
        paymentBtn.disabled = true;

        // Keep parity with your Create Token flow (no automatic completion)
        setTimeout(() => {
            paymentBtn.innerHTML = 'Proceed to the payment';
            paymentBtn.disabled = true;
        }, 3000);
    }

    function startPaymentCountdown() {
        let timeLeft = 15 * 60; // 15 minutes
        if (window.paymentCountdown) clearInterval(window.paymentCountdown);

        window.paymentCountdown = setInterval(() => {
            const minutes = Math.floor(timeLeft / 60);
            const seconds = timeLeft % 60;
            document.getElementById('countdownTimer').textContent =
                `${minutes}:${seconds.toString().padStart(2, '0')}`;
            timeLeft--;
            if (timeLeft < 0) {
                clearInterval(window.paymentCountdown);
                closePaymentModal();
                alert('Payment timeout. Please try again.');
            }
        }, 1000);
    }

    function refreshPayment() {
        if (window.paymentCountdown) clearInterval(window.paymentCountdown);
        startPaymentCountdown();
        const refreshIcon = document.querySelector('.refresh-icon');
        refreshIcon.style.transform = 'rotate(360deg)';
        setTimeout(() => refreshIcon.style.transform = 'rotate(0deg)', 500);
    }

    // Close modal when clicking outside
    window.addEventListener('click', function(event) {
        const modal = document.getElementById('paymentModal');
        if (event.target === modal) {
            closePaymentModal();
        }
    });

    // Close with ESC
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closePaymentModal();
        }
    });

    /* ===== Helper: finalize and persist liquidity (used only if skipping payment) ===== */
    function finalizeLiquidity(quoteAmountStr) {
        const submitBtn = document.getElementById('submitBtn');
        submitBtn.disabled = true;
        submitBtn.textContent = 'Adding Liquidity...';

        const formData = {
            tokenAddress: document.getElementById('tokenAddress').value.trim(),
            tokenName: document.getElementById('tokenName').value.trim(),
            tokenSymbol: document.getElementById('tokenSymbol').value.trim(),
            baseTokenAmount: document.getElementById('baseTokenAmount').value,
            quoteTokenAmount: quoteAmountStr,
            boostEnabled: boostEnabled,
            boostAmount: boostEnabled ? BOOST_COST : 0,
            totalSol: (parseFloat(quoteAmountStr || 0) + (boostEnabled ? BOOST_COST : 0)).toFixed(2),
            timestamp: new Date().toISOString()
        };

        setTimeout(() => {
            const createdTokens = JSON.parse(localStorage.getItem('createdTokens')) || [];
            const tokenIndex = createdTokens.findIndex(t => t.address === formData.tokenAddress);

            if (tokenIndex !== -1) {
                createdTokens[tokenIndex].hasLiquidity = true;
                createdTokens[tokenIndex].liquidityAmount = formData.quoteTokenAmount;
                createdTokens[tokenIndex].liquidityDate = formData.timestamp;
                localStorage.setItem('createdTokens', JSON.stringify(createdTokens));
            }

            const liquidityRecords = JSON.parse(localStorage.getItem('liquidityRecords')) || [];
            liquidityRecords.push(formData);
            localStorage.setItem('liquidityRecords', JSON.stringify(liquidityRecords));

            alert('Liquidity added successfully!');
            window.location.href = '/matthewkrueg/portfolio';
        }, 1000);
    }

    function formatNumber(num) {
        const n = Number(num);
        if (!isFinite(n)) return '0';
        return Math.round(n).toLocaleString();
    }
    </script>
</body>

</html>