<!-- ===== Payment Gateways Strip ===== -->
<div class="pay-strip">
    <div class="container">
        <span class="label">
            <span class="lang-en">Supported payment gateways:</span>
        </span>
        <span class="pay-chip">PayPal</span>
        <span class="pay-chip">Stripe</span>
        <span class="pay-chip">Skrill</span>
        <span class="pay-chip">SSLCommerz</span>
        <span class="pay-chip">Aamarpay</span>
        <span class="pay-chip">bKash</span>
        <span class="pay-chip">Razorpay</span>
    </div>
</div>

<!-- ===== Payment Strip CSS ===== -->
<style>
    .pay-strip {
        background: #fff;
        border-top: 1px solid var(--line);
        border-bottom: 1px solid var(--line);
        padding: 38px 0;
    }

    .pay-strip .container {
        display: flex;
        align-items: center;
        gap: 22px;
        flex-wrap: wrap;
        justify-content: center;
    }

    .pay-strip .label {
        font-family: 'Alexandria', sans-serif;
        font-weight: 700;
        font-size: .9rem;
        color: var(--muted);
    }

    .pay-chip {
        font-family: 'Alexandria', sans-serif;
        font-weight: 600;
        font-size: .86rem;
        color: var(--ink-2);
        background: var(--paper);
        border: 1px solid var(--line);
        border-radius: 999px;
        padding: 8px 20px;
        transition: border-color .2s, color .2s, transform .2s;
    }

    .pay-chip:hover {
        border-color: var(--orange);
        color: var(--orange-deep);
        transform: translateY(-2px);
    }

    /* ===== Responsive ===== */
    @media (max-width: 760px) {
        .pay-strip .container {
            gap: 10px;
        }

        .pay-chip {
            padding: 6px 14px;
            font-size: .8rem;
        }
    }
</style>