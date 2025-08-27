<?php
/**
 * Template Name: Token Creation Template
 * 
 * Custom WordPress template for multi-step token creation form
 */

get_header(); ?>

<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Token - NovaTools</title>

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
        max-width: 1400px;
        margin: 0 auto;
        padding: 40px 20px;
        display: grid;
        grid-template-columns: 1fr 400px;
        gap: 40px;
    }

    .form-section {
        background: rgba(30, 41, 59, 0.5);
        border-radius: 12px;
        padding: 30px;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(51, 65, 85, 0.3);
    }

    .progress-bar {
        display: flex;
        justify-content: space-between;
        margin-bottom: 40px;
        position: relative;
    }

    .progress-step {
        display: flex;
        flex-direction: column;
        align-items: center;
        position: relative;
        z-index: 2;
    }

    .step-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        margin-bottom: 8px;
        transition: all 0.3s;
    }

    .step-circle.active {
        background: #3b82f6;
        color: white;
    }

    .step-circle.completed {
        background: #10b981;
        color: white;
    }

    .step-circle.inactive {
        background: #374151;
        color: #9ca3af;
    }

    .progress-line {
        position: absolute;
        top: 20px;
        left: 0;
        right: 0;
        height: 2px;
        background: #374151;
        z-index: 1;
    }

    .progress-fill {
        height: 100%;
        background: #3b82f6;
        transition: width 0.5s;
        width: 0%;
    }

    .step-content {
        display: none;
    }

    .step-content.active {
        display: block;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    label {
        display: block;
        margin-bottom: 8px;
        color: #cbd5e1;
        font-weight: 500;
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

    input:focus,
    textarea:focus,
    select:focus {
        outline: none;
        border-color: #3b82f6;
    }

    textarea {
        resize: vertical;
        min-height: 100px;
    }

    .icon-upload {
        border: 2px dashed rgba(71, 85, 105, 0.5);
        border-radius: 8px;
        padding: 40px;
        text-align: center;
        cursor: pointer;
        transition: border-color 0.3s;
    }

    .icon-upload:hover {
        border-color: #3b82f6;
    }

    .icon-preview {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        margin: 0 auto 10px;
        background: rgba(71, 85, 105, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 32px;
        overflow: hidden;
    }

    .icon-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
    }

    .toggle-switch {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px 0;
        border-bottom: 1px solid rgba(71, 85, 105, 0.3);
    }

    .toggle-switch:last-child {
        border-bottom: none;
    }

    .switch-info h4 {
        color: white;
        margin-bottom: 4px;
    }

    .switch-info p {
        color: #94a3b8;
        font-size: 14px;
    }

    .switch {
        position: relative;
        width: 48px;
        height: 24px;
        background: #374151;
        border-radius: 24px;
        cursor: pointer;
        transition: background 0.3s;
    }

    .switch.active {
        background: #3b82f6;
    }

    .switch-slider {
        position: absolute;
        top: 2px;
        left: 2px;
        width: 20px;
        height: 20px;
        background: white;
        border-radius: 50%;
        transition: transform 0.3s;
    }

    .switch.active .switch-slider {
        transform: translateX(24px);
    }

    .cost-display {
        text-align: center;
        margin: 30px 0;
    }

    .cost-amount {
        font-size: 48px;
        font-weight: 700;
        color: #10b981;
        margin-bottom: 8px;
    }

    .cost-label {
        color: #94a3b8;
        font-size: 16px;
    }

    .navigation-buttons {
        display: flex;
        justify-content: space-between;
        margin-top: 40px;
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
    }

    .btn-secondary {
        background: transparent;
        color: #94a3b8;
        border: 1px solid #374151;
    }

    .btn-secondary:hover {
        background: #374151;
        color: white;
    }

    .btn-primary {
        background: #3b82f6;
        color: white;
    }

    .btn-primary:hover {
        background: #2563eb;
    }

    .btn-success {
        background: #10b981;
        color: white;
    }

    .btn-success:hover {
        background: #059669;
    }

    .preview-section {
        background: rgba(30, 41, 59, 0.5);
        border-radius: 12px;
        padding: 30px;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(51, 65, 85, 0.3);
        height: fit-content;
    }

    .token-card {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 30px;
    }

    .token-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        overflow: hidden;
    }

    .token-icon img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 50%;
    }

    .token-info h3 {
        margin-bottom: 4px;
        font-size: 20px;
    }

    .token-symbol {
        color: #94a3b8;
        font-size: 14px;
    }

    .preview-item {
        display: flex;
        justify-content: space-between;
        margin-bottom: 12px;
        padding-bottom: 8px;
        border-bottom: 1px solid rgba(71, 85, 105, 0.3);
    }

    .preview-item-description {
        display: flex;
        flex-direction: column;
    }

    .preview-item-description .preview-label {
        width: 100%;
    }

    .preview-item-description .preview-value {
        max-width: 100%;
        width: 100%;
        text-align: left;
    }

    .preview-item:last-child {
        border-bottom: none;
        margin-bottom: 20px;
    }

    .preview-label {
        color: #94a3b8;
    }

    .preview-value {
        color: white;
        font-weight: 500;
        text-align: right;
        max-width: 200px;
        word-break: break-word;
    }

    .security-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 16px;
    }

    .security-tag {
        background: rgba(59, 130, 246, 0.2);
        color: #60a5fa;
        padding: 4px 12px;
        border-radius: 16px;
        font-size: 12px;
        font-weight: 500;
    }

    .success-modal,
    .payment-modal {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.8);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 1000;
    }

    .success-content,
    .payment-content {
        background: rgba(30, 41, 59, 0.95);
        border-radius: 16px;
        padding: 40px;
        text-align: center;
        width: 100%;
        max-width: 700px;
        border: 1px solid rgba(51, 65, 85, 0.3);
        backdrop-filter: blur(10px);
    }

    .payment-content {
        background: rgba(24, 24, 27, 0.95);
        max-width: 600px;
        padding: 30px;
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
        transition: color 0.3s;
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
        transition: border-color 0.3s;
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
        background: rgba(156, 163, 175, 0.2);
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
        transition: background 0.3s;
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

    .success-icon {
        width: 80px;
        height: 80px;
        background: #10b981;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
        font-size: 32px;
    }

    .token-address {
        background: rgba(51, 65, 85, 0.5);
        padding: 12px;
        border-radius: 8px;
        margin: 20px 0;
        font-family: monospace;
        word-break: break-all;
        border: 1px solid rgba(71, 85, 105, 0.3);
    }

    .token-stats {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        margin: 20px 0;
    }

    .stat-box {
        background: rgba(51, 65, 85, 0.3);
        padding: 16px;
        border-radius: 8px;
        text-align: center;
    }

    .stat-value {
        font-size: 18px;
        font-weight: 600;
        color: #10b981;
        margin-bottom: 4px;
    }

    .stat-label {
        color: #94a3b8;
        font-size: 12px;
    }

    .review-section {
        background: rgba(51, 65, 85, 0.3);
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .review-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 0;
        border-bottom: 1px solid rgba(71, 85, 105, 0.3);
    }

    .review-item:last-child {
        border-bottom: none;
    }

    .review-label {
        color: #cbd5e1;
        font-weight: 500;
    }

    .review-value {
        color: white;
        font-weight: 600;
    }

    .loading-spinner {
        border: 3px solid rgba(255, 255, 255, 0.3);
        border-top: 3px solid #3b82f6;
        border-radius: 50%;
        width: 24px;
        height: 24px;
        animation: spin 1s linear infinite;
        display: inline-block;
        margin-right: 8px;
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

    .footer-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 40px 20px;
        gap: 40px;
        display: flex;
        flex-direction: column;
    }

    .footer-bottom {
        margin-top: 40px;
        padding-top: 20px;
        border-top: 1px solid #2d2e36;
        text-align: center;
        color: #6b7280;
        font-size: 14px;
    }

    div#transactionFields {
        flex-direction: column;
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }

    @media (max-width: 768px) {
        .container {
            grid-template-columns: 1fr;
            padding: 20px 10px;
        }

        .navbar {
            padding: 15px 20px;
        }

        .nav-links {
            display: none;
        }

        .form-row {
            grid-template-columns: 1fr;
        }

        .form-section,
        .preview-section {
            padding: 20px;
        }

        .progress-bar {
            margin-bottom: 30px;
        }

        .progress-step span {
            font-size: 12px;
        }

        .footer {
            grid-template-columns: 1fr;
            text-align: center;
            gap: 24px;
        }
    }
    </style>
</head>

<body <?php body_class(); ?>>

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
            <li><a href="/matthewkrueg/create-token" class="active">Create Token</a></li>
            <li><a href="/matthewkrueg/add-liquidity">Add Liquidity</a></li>
            <li><a href="/matthewkrueg/portfolio">Portfolio</a></li>
        </ul>
    </nav>

    <!-- Main Container -->
    <div class="container">
        <!-- Form Section -->
        <div class="form-section">
            <!-- Progress Bar -->
            <div class="progress-bar">
                <div class="progress-line">
                    <div class="progress-fill" id="progressFill"></div>
                </div>
                <div class="progress-step">
                    <div class="step-circle active" id="step1Circle">1</div>
                    <span>Token Info</span>
                </div>
                <div class="progress-step">
                    <div class="step-circle inactive" id="step2Circle">2</div>
                    <span>Advanced Settings</span>
                </div>
                <div class="progress-step">
                    <div class="step-circle inactive" id="step3Circle">3</div>
                    <span>Review & Create</span>
                </div>
            </div>

            <!-- Step 1: Token Info -->
            <div class="step-content active" id="step1">
                <h2>Step 1: Token Info</h2>
                <div class="form-row">
                    <div class="form-group">
                        <label>Token Name</label>
                        <input type="text" id="tokenName" placeholder="Enter token name" oninput="updatePreview()">
                    </div>
                    <div class="form-group">
                        <label>Symbol</label>
                        <input type="text" id="tokenSymbol" placeholder="Enter symbol" maxlength="10"
                            oninput="updatePreview()">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Total Supply</label>
                        <input type="number" id="totalSupply" placeholder="1,000,000,000" min="1"
                            oninput="updatePreview()">
                    </div>
                    <div class="form-group">
                        <label>Decimals</label>
                        <select id="decimals" onchange="updatePreview()">
                            <option value="9">9 decimals</option>
                            <option value="18">18 decimals</option>
                            <option value="6">6 decimals</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea id="description" placeholder="Describe your token" maxlength="500"
                        oninput="updatePreview()"></textarea>
                </div>
                <div class="form-group">
                    <label>Token Icon</label>
                    <div class="icon-upload" onclick="document.getElementById('iconInput').click()">
                        <div class="icon-preview" id="iconPreview">📷</div>
                        <p>Click to upload icon</p>
                        <input type="file" id="iconInput" style="display: none;" accept="image/*"
                            onchange="handleIconUpload(this)">
                    </div>
                </div>
            </div>

            <!-- Step 2: Advanced Settings -->
            <div class="step-content" id="step2">
                <h2>Step 2: Advanced Settings</h2>

                <div class="cost-display">
                    <div class="cost-amount" id="costAmount">FREE</div>
                    <div class="cost-label">Total Cost</div>
                </div>

                <div class="toggle-switch">
                    <div class="switch-info">
                        <h4>🔒 Revoke Freeze Authority</h4>
                        <p>Freeze Authority allows you to freeze token accounts of holders.</p>
                    </div>
                    <div class="switch active" id="freezeSwitch" onclick="toggleSwitch(this, 'freezeAuthority')">
                        <div class="switch-slider"></div>
                    </div>
                </div>

                <div class="toggle-switch">
                    <div class="switch-info">
                        <h4>🪙 Revoke Mint Authority</h4>
                        <p>Mint Authority allows you to mint more supply of your token.</p>
                    </div>
                    <div class="switch active" id="mintSwitch" onclick="toggleSwitch(this, 'mintAuthority')">
                        <div class="switch-slider"></div>
                    </div>
                </div>

                <div class="toggle-switch">
                    <div class="switch-info">
                        <h4>🔄 Revoke Update Authority</h4>
                        <p>Update Authority allows you to update token metadata.</p>
                    </div>
                    <div class="switch active" id="updateSwitch" onclick="toggleSwitch(this, 'updateAuthority')">
                        <div class="switch-slider"></div>
                    </div>
                </div>

                <div class="toggle-switch">
                    <div class="switch-info">
                        <h4>👤 Custom Creator Address</h4>
                        <p>Customize who created the token</p>
                    </div>
                    <div class="switch" id="creatorSwitch" onclick="toggleSwitch(this, 'customCreator')">
                        <div class="switch-slider"></div>
                    </div>
                </div>

                <div id="creatorAddress" style="display: none; margin-top: 20px;">
                    <div class="form-group">
                        <label>Creator Address</label>
                        <input type="text" id="creatorAddressInput" placeholder="Enter Solana wallet address"
                            onchange="saveToCookies()">
                    </div>
                </div>

                <div class="toggle-switch">
                    <div class="switch-info">
                        <h4>💧 Add Initial Liquidity</h4>
                        <p>Create a liquidity pool on Raydium instantly.</p>
                    </div>
                    <div class="switch" id="liquiditySwitch" onclick="toggleSwitch(this, 'addLiquidity')">
                        <div class="switch-slider"></div>
                    </div>
                </div>

                <div id="liquiditySettings" style="display: none; margin-top: 20px;">
                    <div class="form-group">
                        <label>Base Token amount (<span id="baseTokenSymbol">MCAT</span>) <span
                                style="color: #94a3b8;">Available: <span id="maxTokens">1,000,000,000</span>
                                MAX</span></label>
                        <input type="number" id="baseAmount" placeholder="900,000,000" oninput="updatePreview()"
                            onchange="saveToCookies()">
                    </div>
                    <div class="form-group">
                        <label>Quote Token amount (SOL)</label>
                        <input type="number" id="quoteAmount" placeholder="1" step="0.01" min="0.3" max="100"
                            oninput="updateCost()" onchange="saveToCookies()">
                        <small style="color: #94a3b8;">Min: 0.3 SOL | Max: 100 SOL</small>
                    </div>
                </div>
            </div>

            <!-- Step 3: Review & Create -->
            <div class="step-content" id="step3">
                <h2>Step 3: Review & Create</h2>
                <div id="reviewContent">
                    <!-- Review content will be populated by JavaScript -->
                </div>
                <div class="cost-display">
                    <div class="cost-amount" id="finalCost">FREE</div>
                    <div class="cost-label">Total Cost</div>
                </div>
            </div>

            <!-- Navigation Buttons -->
            <div class="navigation-buttons">
                <button class="btn btn-secondary" id="prevBtn" onclick="previousStep()" style="display: none;">←
                    Previous</button>
                <button class="btn btn-primary" id="nextBtn" onclick="nextStep()">Next →</button>
                <button class="btn btn-success" id="createBtn" onclick="createToken()" style="display: none;">Create
                    Token</button>
            </div>
        </div>

        <!-- Preview Section -->
        <div class="preview-section">
            <h3>Token Preview</h3>
            <div class="token-card">
                <div class="token-icon" id="previewIcon">🌙</div>
                <div class="token-info">
                    <h3 id="previewName">MoonCatnip</h3>
                    <div class="token-symbol" id="previewSymbol">$MCAT</div>
                </div>
            </div>

            <div class="preview-item">
                <span class="preview-label">Total Supply:</span>
                <span class="preview-value" id="previewSupply">1,000,000,000</span>
            </div>
            <div class="preview-item">
                <span class="preview-label">Decimals:</span>
                <span class="preview-value" id="previewDecimals">9</span>
            </div>
            <div class="preview-item-description" id="preview-item-description">
                <span class="preview-label">Description:</span>
                <span class="preview-value" id="previewDescription">For the crypto cats chasing the moon, MoonCatnip
                    gives you nine lives in DeFi adventures!</span>
            </div>

            <h4>Security Features:</h4>
            <div class="security-tags" id="securityTags">
                <span class="security-tag">Revoke Freeze Authority</span>
                <span class="security-tag">Revoke Mint Authority</span>
                <span class="security-tag">Revoke Update Authority</span>
            </div>
        </div>
    </div>

    <!-- Payment Modal -->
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
                <div class="payment-amount-value" id="paymentAmount">2.000000 SOL</div>
            </div>

            <div class="expiration-time">
                <div class="expiration-dot"></div>
                <span>Expiration time</span>
                <span class="countdown-timer" id="countdownTimer">14:47</span>
            </div>

            <!-- <div class="payment-field">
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
            </div> -->

            <!-- Currency and Network fields -->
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

            <!-- Transaction fields (hidden by default) -->
            <div id="transactionFields" style="display:none;">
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

            <button class="payment-btn" onclick="processPayment()">
                Proceed to the payment
            </button>

            <div class="payment-footer">
                <div style="margin-bottom: 8px;">🔒 Encrypted & Secure Payment</div>
                <div>By paying you agree to our <a href="#">terms of service</a></div>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <div class="success-modal" id="successModal">
        <div class="success-content">
            <div class="success-icon">✓</div>
            <h2>Token Created Successfully!</h2>
            <p>Your SPL token <strong id="successTokenName">MCAT</strong> has been deployed.</p>

            <div class="token-address">
                <strong>Token Address</strong><br>
                <span id="tokenAddress">LwJz5nQJ5fmcjdi4zKQgiKwR6RxqwP1qZe59.nova</span>
                <button onclick="copyAddress()"
                    style="margin-left: 10px; background: none; border: none; color: #60a5fa; cursor: pointer;">📋</button>
            </div>

            <div class="token-stats">
                <div class="stat-box">
                    <div class="stat-value" id="successSymbol">MCAT</div>
                    <div class="stat-label">Symbol</div>
                </div>
                <div class="stat-box">
                    <div class="stat-value" id="successSupply">1,000,000,000</div>
                    <div class="stat-label">Total Supply</div>
                </div>
            </div>

            <div style="display: flex; gap: 16px; margin-top: 30px; justify-content: center; flex-wrap: wrap;">
                <button class="btn btn-primary" onclick="addLiquidity()">Add Liquidity</button>
                <button class="btn btn-secondary" onclick="createAnother()">Create Another</button>
            </div>
        </div>
    </div>


    <!-- Footer -->
    <div class="footer-container">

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
    let currentStep = 1;
    let tokenAddress = null;
    let tokenData = {
        name: 'MoonCatnip',
        symbol: 'MCAT',
        totalSupply: '1000000000',
        decimals: '9',
        description: '',
        icon: '',
        freezeAuthority: true,
        mintAuthority: true,
        updateAuthority: true,
        customCreator: false,
        creatorAddress: '',
        addLiquidity: false,
        baseAmount: '',
        quoteAmount: ''
    };

    // Initialize form with default values
    document.addEventListener('DOMContentLoaded', function() {
        loadFromCookies();
        updatePreview();
        updateSecurityTags();
    });

    function updatePreview() {
        // Get form values
        const name = document.getElementById('tokenName').value || 'MoonCatnip';
        const symbol = document.getElementById('tokenSymbol').value || 'MCAT';
        const supply = document.getElementById('totalSupply').value || '1000000000';
        const decimals = document.getElementById('decimals').value || '9';
        // const description = document.getElementById('description').value || 'For the crypto cats chasing the moon, MoonCatnip gives you nine lives in DeFi adventures!';
        const description = document.getElementById('description').value || "";
        const previewItemDescription = document.getElementById('preview-item-description');

        // Update preview
        document.getElementById('previewName').textContent = name;
        document.getElementById('previewSymbol').textContent = '$' + symbol;
        document.getElementById('previewSupply').textContent = formatNumber(supply);
        document.getElementById('previewDecimals').textContent = decimals;
        document.getElementById('previewDescription').textContent = description;

        // Update base token symbol in liquidity section
        const baseTokenSymbol = document.getElementById('baseTokenSymbol');
        const maxTokens = document.getElementById('maxTokens');
        previewItemDescription.style.display = description ? 'flex' : 'none'

        if (baseTokenSymbol) baseTokenSymbol.textContent = symbol;
        if (maxTokens) maxTokens.textContent = formatNumber(supply);

        // Store in tokenData
        tokenData.name = name;
        tokenData.symbol = symbol;
        tokenData.totalSupply = supply;
        tokenData.decimals = decimals;
        tokenData.description = description;

        // Save to cookies
        saveToCookies();
    }

    function formatNumber(num) {
        if (!num) return '0';
        return parseInt(num).toLocaleString();
    }

    function handleIconUpload(input) {
        if (input.files && input.files[0]) {
            const file = input.files[0];
            const reader = new FileReader();

            reader.onload = function(e) {
                const imgData = e.target.result;
                tokenData.icon = imgData;

                // Update preview icon
                document.getElementById('iconPreview').innerHTML = `<img src="${imgData}" alt="Token Icon">`;
                document.getElementById('previewIcon').innerHTML = `<img src="${imgData}" alt="Token Icon">`;

                saveToCookies();
            };

            reader.readAsDataURL(file);
        }
    }

    function toggleSwitch(element, property) {
        element.classList.toggle('active');
        tokenData[property] = element.classList.contains('active');

        // Handle special cases
        if (property === 'customCreator') {
            const creatorDiv = document.getElementById('creatorAddress');
            creatorDiv.style.display = tokenData[property] ? 'block' : 'none';
            if (tokenData[property]) {
                tokenData.creatorAddress = document.getElementById('creatorAddressInput').value || '';
            } else {
                tokenData.creatorAddress = '';
            }
        }

        if (property === 'addLiquidity') {
            const liquidityDiv = document.getElementById('liquiditySettings');
            liquidityDiv.style.display = tokenData[property] ? 'block' : 'none';

            if (tokenData[property]) {
                tokenData.baseAmount = document.getElementById('baseAmount').value || '';
                tokenData.quoteAmount = document.getElementById('quoteAmount').value || '';
            } else {
                tokenData.baseAmount = '';
                tokenData.quoteAmount = '';
            }
            updateCost();
        }

        updateSecurityTags();
        saveToCookies();
    }

    function updateSecurityTags() {
        const tagsContainer = document.getElementById('securityTags');
        tagsContainer.innerHTML = '';

        if (tokenData.freezeAuthority) {
            tagsContainer.innerHTML += '<span class="security-tag">Revoke Freeze Authority</span>';
        }
        if (tokenData.mintAuthority) {
            tagsContainer.innerHTML += '<span class="security-tag">Revoke Mint Authority</span>';
        }
        if (tokenData.updateAuthority) {
            tagsContainer.innerHTML += '<span class="security-tag">Revoke Update Authority</span>';
        }
        if (tokenData.customCreator) {
            tagsContainer.innerHTML += '<span class="security-tag">Custom Creator</span>';
        }
        if (tokenData.addLiquidity) {
            tagsContainer.innerHTML += '<span class="security-tag">Auto-Liquidity</span>';
        }
    }

    function updateCost() {
        const quoteAmount = parseFloat(document.getElementById('quoteAmount')?.value || 0);
        let cost = 'FREE';

        if (tokenData.addLiquidity && quoteAmount > 0) {
            cost = `${quoteAmount.toFixed(2)} SOL`;
            tokenData.quoteAmount = quoteAmount.toString();
        }

        document.getElementById('costAmount').textContent = cost;
        document.getElementById('finalCost').textContent = cost;

        saveToCookies();
    }

    function validateStep1() {
        const name = document.getElementById('tokenName').value.trim();
        const symbol = document.getElementById('tokenSymbol').value.trim();
        const supply = document.getElementById('totalSupply').value;

        if (!name) {
            alert('Please enter a token name');
            return false;
        }
        if (!symbol) {
            alert('Please enter a token symbol');
            return false;
        }
        if (!supply || supply <= 0) {
            alert('Please enter a valid total supply');
            return false;
        }
        return true;
    }

    function validateStep2() {
        if (tokenData.addLiquidity) {
            const baseAmount = parseFloat(document.getElementById('baseAmount').value || 0);
            const quoteAmount = parseFloat(document.getElementById('quoteAmount').value || 0);
            const maxSupply = parseFloat(tokenData.totalSupply || 0);

            if (baseAmount <= 0 || baseAmount > maxSupply) {
                alert(`Please enter a valid base amount (1 - ${formatNumber(maxSupply)})`);
                return false;
            }
            if (quoteAmount < 0.3 || quoteAmount > 100) {
                alert('Please enter a valid SOL amount (0.3 - 100 SOL)');
                return false;
            }
        }

        if (tokenData.customCreator) {
            const creatorAddress = document.getElementById('creatorAddressInput').value.trim();
            if (!creatorAddress) {
                alert('Please enter a creator address');
                return false;
            }
            // Basic Solana address validation (base58, ~44 chars)
            if (creatorAddress.length < 32 || creatorAddress.length > 44) {
                alert('Please enter a valid Solana address');
                return false;
            }
            tokenData.creatorAddress = creatorAddress;
        }

        return true;
    }

    function nextStep() {
        // Validate current step
        if (currentStep === 1 && !validateStep1()) {
            return;
        }
        if (currentStep === 2 && !validateStep2()) {
            return;
        }

        if (currentStep < 3) {
            // Hide current step
            document.getElementById(`step${currentStep}`).classList.remove('active');
            document.getElementById(`step${currentStep}Circle`).classList.remove('active');
            document.getElementById(`step${currentStep}Circle`).classList.add('completed');

            currentStep++;

            // Show next step
            document.getElementById(`step${currentStep}`).classList.add('active');
            document.getElementById(`step${currentStep}Circle`).classList.remove('inactive');
            document.getElementById(`step${currentStep}Circle`).classList.add('active');

            // Update progress bar
            const progress = ((currentStep - 1) / 2) * 100;
            document.getElementById('progressFill').style.width = progress + '%';

            // Update buttons
            document.getElementById('prevBtn').style.display = 'inline-block';

            if (currentStep === 3) {
                document.getElementById('nextBtn').style.display = 'none';
                document.getElementById('createBtn').style.display = 'inline-block';
                generateReview();
            }
        }
    }

    function previousStep() {
        if (currentStep > 1) {
            // Hide current step
            document.getElementById(`step${currentStep}`).classList.remove('active');
            document.getElementById(`step${currentStep}Circle`).classList.remove('active');
            document.getElementById(`step${currentStep}Circle`).classList.add('inactive');

            currentStep--;

            // Show previous step
            document.getElementById(`step${currentStep}`).classList.add('active');
            document.getElementById(`step${currentStep}Circle`).classList.remove('completed');
            document.getElementById(`step${currentStep}Circle`).classList.add('active');

            // Update progress bar
            const progress = ((currentStep - 1) / 2) * 100;
            document.getElementById('progressFill').style.width = progress + '%';

            // Update buttons
            if (currentStep === 1) {
                document.getElementById('prevBtn').style.display = 'none';
            }

            document.getElementById('nextBtn').style.display = 'inline-block';
            document.getElementById('createBtn').style.display = 'none';
        }
    }

    function generateReview() {
        const reviewContent = document.getElementById('reviewContent');

        let html = `
                <div class="review-section">
                    <h3>Token Information</h3>
                    <div class="review-item">
                        <span class="review-label">Name:</span>
                        <span class="review-value">${tokenData.name}</span>
                    </div>
                    <div class="review-item">
                        <span class="review-label">Symbol:</span>
                        <span class="review-value">${tokenData.symbol}</span>
                    </div>
                    <div class="review-item">
                        <span class="review-label">Total Supply:</span>
                        <span class="review-value">${formatNumber(tokenData.totalSupply)}</span>
                    </div>
                    <div class="review-item">
                        <span class="review-label">Decimals:</span>
                        <span class="review-value">${tokenData.decimals}</span>
                    </div>
                    <div class="review-item">
                        <span class="review-label">Description:</span>
                        <span class="review-value">${tokenData.description}</span>
                    </div>
                </div>

                <div class="review-section">
                    <h3>Security Settings</h3>
                    <div class="review-item">
                        <span class="review-label">Freeze Authority:</span>
                        <span class="review-value">${tokenData.freezeAuthority ? 'Revoked ✓' : 'Enabled ⚠️'}</span>
                    </div>
                    <div class="review-item">
                        <span class="review-label">Mint Authority:</span>
                        <span class="review-value">${tokenData.mintAuthority ? 'Revoked ✓' : 'Enabled ⚠️'}</span>
                    </div>
                    <div class="review-item">
                        <span class="review-label">Update Authority:</span>
                        <span class="review-value">${tokenData.updateAuthority ? 'Revoked ✓' : 'Enabled ⚠️'}</span>
                    </div>
                    ${tokenData.customCreator ? `
                    <div class="review-item">
                        <span class="review-label">Creator Address:</span>
                        <span class="review-value">${tokenData.creatorAddress.substring(0, 8)}...${tokenData.creatorAddress.substring(tokenData.creatorAddress.length - 8)}</span>
                    </div>
                    ` : ''}
                </div>
            `;

        if (tokenData.addLiquidity) {
            html += `
                    <div class="review-section">
                        <h3>Liquidity Pool</h3>
                        <div class="review-item">
                            <span class="review-label">Base Amount (${tokenData.symbol}):</span>
                            <span class="review-value">${formatNumber(tokenData.baseAmount)}</span>
                        </div>
                        <div class="review-item">
                            <span class="review-label">Quote Amount (SOL):</span>
                            <span class="review-value">${tokenData.quoteAmount}</span>
                        </div>
                        
                        <div class="review-item">
                            <span class="review-label">Initial Liquidity:</span>
                            <span class="review-value">${(parseFloat(tokenData.quoteAmount)).toFixed(2)} SOL</span>
                        </div>
                    </div>
                `;
        }

        reviewContent.innerHTML = html;
    }


    function createToken() {
        const createBtn = document.getElementById('createBtn');

        const quoteAmount = parseFloat(tokenData.quoteAmount || 0);
        if (tokenData.addLiquidity && quoteAmount > 0) {
            showPaymentModal(quoteAmount);
            return;
        }

        if (!tokenAddress) {
            tokenAddress = generateFakeAddress();
        }

        createBtn.innerHTML = '<div class="loading-spinner"></div>Creating Token...';
        createBtn.disabled = true;

        setTimeout(() => {
            saveTokenToLocalStorage(tokenData);
            completeTokenCreation();

            createBtn.innerHTML = 'Create Token';
            createBtn.disabled = false;
        }, 1500);
    }


    
    function saveTokenToLocalStorage(tokenData) {
        let createdTokens = JSON.parse(localStorage.getItem('createdTokens')) || [];

        const idx = createdTokens.findIndex(t => t.address === tokenAddress);
        const toSave = {
            name: tokenData.name,
            symbol: tokenData.symbol,
            icon: tokenData.icon || '',
            totalSupply: tokenData.totalSupply,
            decimals: tokenData.decimals || '9',
            description: tokenData.description || '',
            address: tokenAddress,
            hasLiquidity: false
        };

        if (idx !== -1) {
            createdTokens[idx] = {
                ...createdTokens[idx],
                ...toSave
            };
        } else {
            createdTokens.push(toSave);
        }

        localStorage.setItem('createdTokens', JSON.stringify(createdTokens));
    }



    function showPaymentModal(amount) {
        document.getElementById('paymentAmount').textContent = `${amount.toFixed(6)} SOL`;

        startPaymentCountdown();

        document.getElementById('paymentModal').style.display = 'flex';
    }

    function startPaymentCountdown() {
        let timeLeft = 15 * 60; // 15 minutes in seconds

        const countdownInterval = setInterval(() => {
            const minutes = Math.floor(timeLeft / 60);
            const seconds = timeLeft % 60;

            document.getElementById('countdownTimer').textContent =
                `${minutes}:${seconds.toString().padStart(2, '0')}`;

            timeLeft--;

            if (timeLeft < 0) {
                clearInterval(countdownInterval);
                // Handle payment timeout
                document.getElementById('paymentModal').style.display = 'none';
                alert('Payment timeout. Please try again.');
            }
        }, 1000);

        // Store interval ID to clear it when payment is completed
        window.paymentCountdown = countdownInterval;
    }





    //new code 

    function openPaymentModal() {
        const modal = document.getElementById('paymentModal');
        modal.style.display = 'block';

        resetPaymentModal();
    }

    function closePaymentModal() {
        document.getElementById('paymentModal').style.display = 'none';
        resetPaymentModal();
    }

    function resetPaymentModal() {
        // Reset to default state
        document.getElementById("currencyNetworkFields").style.display = "block";
        document.getElementById("transactionFields").style.display = "none";


        const paymentBtn = document.querySelector('.payment-btn');
        paymentBtn.innerHTML = 'Proceed to the payment';
        paymentBtn.disabled = false;
    }

    function processPayment() {
        const paymentBtn = document.querySelector('.payment-btn');

        // Hide currency & network fields
        document.getElementById("currencyNetworkFields").style.display = "none";

        // Show transaction fields
        document.getElementById("transactionFields").style.display = "flex";

        // Change button text
        paymentBtn.innerHTML = '<div class="loading-spinner"></div>Processing Payment...';
        paymentBtn.disabled = true;

        setTimeout(() => {
            paymentBtn.innerHTML = 'Proceed to the payment';
            paymentBtn.disabled = true;
        }, 3000);
    }

    // Close modal when clicking outside of it
    window.addEventListener('click', function(event) {
        const modal = document.getElementById('paymentModal');
        if (event.target === modal) {
            closePaymentModal();
        }
    });


    //new code end


    function completeTokenCreation() {
        if (!tokenAddress) {
            tokenAddress = generateFakeAddress();
        }

        document.getElementById('successTokenName').textContent = tokenData.symbol;
        document.getElementById('tokenAddress').textContent = tokenAddress;
        document.getElementById('successSymbol').textContent = tokenData.symbol;
        document.getElementById('successSupply').textContent = formatNumber(tokenData.totalSupply);

        document.getElementById('successModal').style.display = 'flex';

        clearFormData();
    }


    function refreshPayment() {
        // Restart countdown timer
        if (window.paymentCountdown) {
            clearInterval(window.paymentCountdown);
        }
        startPaymentCountdown();

        // Add visual feedback
        const refreshIcon = document.querySelector('.refresh-icon');
        refreshIcon.style.transform = 'rotate(360deg)';
        setTimeout(() => {
            refreshIcon.style.transform = 'rotate(0deg)';
        }, 500);
    }

    function generateFakeAddress() {
        const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
        let result = '';
        for (let i = 0; i < 44; i++) {
            result += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        return result;
    }

    function copyAddress() {
        const address = document.getElementById('tokenAddress').textContent;
        navigator.clipboard.writeText(address).then(() => {
            // Show temporary feedback
            const button = event.target;
            const originalText = button.textContent;
            button.textContent = '✓';
            setTimeout(() => {
                button.textContent = originalText;
            }, 1000);
        });
    }

    function addLiquidity() {
        document.getElementById('successModal').style.display = 'none';
        const addr = document.getElementById('tokenAddress').textContent || tokenAddress;
        const params = new URLSearchParams({
            token: addr
        });
        window.location.href = `/matthewkrueg/add-liquidity/?${params.toString()}`;
    }


    function createAnother() {
        document.getElementById('successModal').style.display = 'none';
        resetForm();
    }

    function resetForm() {
        // Reset to step 1
        currentStep = 1;

        // Reset all steps
        for (let i = 1; i <= 3; i++) {
            document.getElementById(`step${i}`).classList.remove('active');
            document.getElementById(`step${i}Circle`).classList.remove('active', 'completed');
            document.getElementById(`step${i}Circle`).classList.add('inactive');
        }

        // Activate step 1
        document.getElementById('step1').classList.add('active');
        document.getElementById('step1Circle').classList.remove('inactive');
        document.getElementById('step1Circle').classList.add('active');

        // Reset progress bar
        document.getElementById('progressFill').style.width = '0%';

        // Reset buttons
        document.getElementById('prevBtn').style.display = 'none';
        document.getElementById('nextBtn').style.display = 'inline-block';
        document.getElementById('createBtn').style.display = 'none';

        // Reset form fields
        document.getElementById('tokenName').value = '';
        document.getElementById('tokenSymbol').value = '';
        document.getElementById('totalSupply').value = '';
        document.getElementById('decimals').value = '9';
        document.getElementById('description').value = '';
        document.getElementById('iconInput').value = '';
        document.getElementById('iconPreview').innerHTML = '📷';

        if (document.getElementById('creatorAddressInput')) {
            document.getElementById('creatorAddressInput').value = '';
        }
        if (document.getElementById('baseAmount')) {
            document.getElementById('baseAmount').value = '';
        }
        if (document.getElementById('quoteAmount')) {
            document.getElementById('quoteAmount').value = '';
        }

        // Reset switches
        document.getElementById('freezeSwitch').classList.add('active');
        document.getElementById('mintSwitch').classList.add('active');
        document.getElementById('updateSwitch').classList.add('active');
        document.getElementById('creatorSwitch').classList.remove('active');
        document.getElementById('liquiditySwitch').classList.remove('active');

        // Hide conditional sections
        document.getElementById('creatorAddress').style.display = 'none';
        document.getElementById('liquiditySettings').style.display = 'none';

        // Reset tokenData
        tokenData = {
            name: '',
            symbol: '',
            totalSupply: '',
            decimals: '9',
            description: '',
            icon: '',
            freezeAuthority: true,
            mintAuthority: true,
            updateAuthority: true,
            customCreator: false,
            creatorAddress: '',
            addLiquidity: false,
            baseAmount: '',
            quoteAmount: ''
        };

        // Update preview with default values
        updatePreview();
        updateSecurityTags();
        updateCost();

        // Clear cookies
        clearFormData();
    }

    function saveToCookies() {
        try {
            // Get additional form values
            if (document.getElementById('creatorAddressInput')) {
                tokenData.creatorAddress = document.getElementById('creatorAddressInput').value || '';
            }
            if (document.getElementById('baseAmount')) {
                tokenData.baseAmount = document.getElementById('baseAmount').value || '';
            }
            if (document.getElementById('quoteAmount')) {
                tokenData.quoteAmount = document.getElementById('quoteAmount').value || '';
            }

            // Save to localStorage (cookies alternative for client-side storage)
            const dataToSave = JSON.stringify(tokenData);
            if (typeof(Storage) !== "undefined") {
                localStorage.setItem('novatools_token_data', dataToSave);
            }
        } catch (error) {
            console.log('Could not save data:', error);
        }
    }

    function loadFromCookies() {
        try {
            if (typeof(Storage) !== "undefined") {
                const savedData = localStorage.getItem('novatools_token_data');
                if (savedData) {
                    const parsedData = JSON.parse(savedData);
                    tokenData = {
                        ...tokenData,
                        ...parsedData
                    };

                    // Populate form fields
                    if (tokenData.name) document.getElementById('tokenName').value = tokenData.name;
                    if (tokenData.symbol) document.getElementById('tokenSymbol').value = tokenData.symbol;
                    if (tokenData.totalSupply) document.getElementById('totalSupply').value = tokenData.totalSupply;
                    if (tokenData.decimals) document.getElementById('decimals').value = tokenData.decimals;
                    if (tokenData.description) document.getElementById('description').value = tokenData.description;

                    // Set switches
                    if (!tokenData.freezeAuthority) document.getElementById('freezeSwitch').classList.remove('active');
                    if (!tokenData.mintAuthority) document.getElementById('mintSwitch').classList.remove('active');
                    if (!tokenData.updateAuthority) document.getElementById('updateSwitch').classList.remove('active');

                    if (tokenData.customCreator) {
                        document.getElementById('creatorSwitch').classList.add('active');
                        document.getElementById('creatorAddress').style.display = 'block';
                        if (tokenData.creatorAddress) document.getElementById('creatorAddressInput').value = tokenData
                            .creatorAddress;
                    }

                    if (tokenData.addLiquidity) {
                        document.getElementById('liquiditySwitch').classList.add('active');
                        document.getElementById('liquiditySettings').style.display = 'block';
                        if (tokenData.baseAmount) document.getElementById('baseAmount').value = tokenData.baseAmount;
                        if (tokenData.quoteAmount) document.getElementById('quoteAmount').value = tokenData.quoteAmount;
                    }

                    // Set icon if exists
                    if (tokenData.icon) {
                        document.getElementById('iconPreview').innerHTML =
                            `<img src="${tokenData.icon}" alt="Token Icon">`;
                        document.getElementById('previewIcon').innerHTML =
                            `<img src="${tokenData.icon}" alt="Token Icon">`;
                    }
                }
            }
        } catch (error) {
            console.log('Could not load saved data:', error);
        }
    }

    function clearFormData() {
        try {
            if (typeof(Storage) !== "undefined") {
                localStorage.removeItem('novatools_token_data');
            }
        } catch (error) {
            console.log('Could not clear data:', error);
        }
    }


    // Close modal when clicking outside
    document.getElementById('successModal').addEventListener('click', function(e) {
        if (e.target === this) {
            this.style.display = 'none';
        }
    });

    document.getElementById('paymentModal').addEventListener('click', function(e) {
        if (e.target === this) {
            this.style.display = 'none';
            // Clear countdown when closing payment modal
            if (window.paymentCountdown) {
                clearInterval(window.paymentCountdown);
            }
        }
    });

    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            document.getElementById('successModal').style.display = 'none';
            const paymentModal = document.getElementById('paymentModal');
            if (paymentModal.style.display === 'flex') {
                paymentModal.style.display = 'none';
                // Clear countdown when closing payment modal
                if (window.paymentCountdown) {
                    clearInterval(window.paymentCountdown);
                }
            }
        }
    });

    // Auto-save on form changes
    document.addEventListener('input', function(e) {
        if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA' || e.target.tagName === 'SELECT') {
            saveToCookies();
        }
    });
    </script>

    <?php wp_footer(); ?>
</body>

</html>