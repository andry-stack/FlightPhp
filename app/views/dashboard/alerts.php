<?php if (!empty($low_stock) || !empty($late_orders)): ?>
    <section class="dashboard-alerts" aria-labelledby="dashboard-alerts-title">
        <h2 id="dashboard-alerts-title"><?= __('common.alerts') ?></h2>
        <div class="dashboard-alerts__grid">
            <?php if (!empty($low_stock)): ?>
                <a class="dashboard-alert dashboard-alert--warning" href="/articles?stock=low">
                    <span class="dashboard-alert__icon" aria-hidden="true">⚠</span>
                    <span><?= sprintf(__('common.low_stock_alert'), count($low_stock)) ?></span>
                </a>
            <?php endif; ?>
            <?php if (!empty($late_orders)): ?>
                <a class="dashboard-alert dashboard-alert--late" href="/orders?filter=late">
                    <span class="dashboard-alert__icon" aria-hidden="true">⏱</span>
                    <span><?= sprintf(__('common.late_orders_alert'), count($late_orders)) ?></span>
                </a>
            <?php endif; ?>
        </div>
    </section>
<?php endif; ?>
