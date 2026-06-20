<!-- ===== Three Panels Section ===== -->
<section class="section panels" id="panels">
    <div class="container">
        
        <!-- Section Head -->
        <div class="section-head" style="margin: 0 auto 46px; text-align: center;">
            <span class="eyebrow" style="justify-content: center; color: #F8A47F;">
                <span class="lang-en">Three Control Panels</span>
            </span>
            <h2 class="lang-en" style="color: #fff;">A dedicated panel for every role</h2>
            <p class="lang-en" style="color: #B8ADA4;">Separate permissions and a tailored experience for the admin, the courier company, and the merchant.</p>
        </div>

        <!-- Panels Grid -->
        <div class="panel-grid">
            
            <!-- Admin Panel -->
            <div class="panel-card">
                <span class="tag">ADMIN PANEL</span>
                <h3 class="lang-en">Platform Admin</h3>
                <p class="lang-en">Full platform control: companies, subscriptions, plans and content.</p>
                <ul class="lang-en">
                    <li>Companies, subscriptions & plans</li>
                    <li>Users, roles & permissions</li>
                    <li>Frontend website & content setup</li>
                    <li>General settings & database backup</li>
                </ul>
            </div>

            <!-- Company Panel -->
            <div class="panel-card">
                <span class="tag">COMPANY PANEL</span>
                <h3 class="lang-en">Courier Company</h3>
                <p class="lang-en">The operational core: parcels, delivery men, branches, finance and reports.</p>
                <ul class="lang-en">
                    <li>Parcels from pickup to delivery</li>
                    <li>Delivery men, branches & merchants</li>
                    <li>Accounting, wallets & payroll</li>
                    <li>Reports & push notifications</li>
                </ul>
            </div>

            <!-- Merchant Panel -->
            <div class="panel-card">
                <span class="tag">MERCHANT PANEL</span>
                <h3 class="lang-en">Merchant</h3>
                <p class="lang-en">Everything merchants need to follow shipments and money with full transparency.</p>
                <ul class="lang-en">
                    <li>Create, import & track parcels</li>
                    <li>E-wallet & instant payouts</li>
                    <li>Invoices, statements & reports</li>
                    <li>Pickup points & payment accounts</li>
                </ul>
            </div>

        </div>
    </div>
</section>

<!-- ===== Panels CSS ===== -->
<style>
    .panels {
        background: var(--ink);
        color: #fff;
    }

    .panel-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 22px;
    }

    .panel-card {
        background: var(--ink-2);
        border: 1px solid #3A322B;
        border-radius: var(--radius);
        padding: 30px 26px;
        position: relative;
        overflow: hidden;
        transition: transform .25s, border-color .25s;
    }

    .panel-card::before {
        content: "";
        position: absolute;
        top: 0;
        inset-inline-start: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(to left, var(--orange), transparent);
    }

    html[dir="ltr"] .panel-card::before {
        background: linear-gradient(to right, var(--orange), transparent);
    }

    .panel-card:hover {
        transform: translateY(-4px);
        border-color: var(--orange);
    }

    .panel-card .tag {
        font-size: .72rem;
        color: var(--orange);
        font-weight: 600;
        letter-spacing: .08em;
        font-family: 'Alexandria', sans-serif;
    }

    .panel-card h3 {
        font-size: 1.08rem;
        font-weight: 700;
        margin: 10px 0 6px;
        color: #fff;
    }

    .panel-card p {
        font-size: .87rem;
        color: #B8ADA4;
        margin: 12px 0 18px;
    }

    .panel-card ul {
        list-style: none;
        font-size: .85rem;
        color: #D9D0C8;
        padding: 0;
        margin: 0;
    }

    .panel-card li {
        display: flex;
        gap: 9px;
        align-items: flex-start;
        margin-bottom: 8px;
    }

    .panel-card li::before {
        content: "";
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: var(--orange);
        margin-top: 10px;
        flex-shrink: 0;
    }

    /* ===== Responsive ===== */
    @media (max-width: 960px) {
        .panel-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 760px) {
        .panel-grid {
            grid-template-columns: 1fr;
        }
    }
</style>