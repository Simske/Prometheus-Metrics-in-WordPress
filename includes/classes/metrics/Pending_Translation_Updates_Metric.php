<?php

namespace WP_Prometheus_Metrics\metrics;
class Pending_Translation_Updates_Metric extends Abstract_Gauge_Metric
{

    public function __construct()
    {
        parent::__construct('pending_updates_translations');
    }

    function get_metric_value()
    {
        $count = 0;
        foreach (['update_core', 'update_plugins', 'update_themes'] as $transient) {
            $status = get_site_transient($transient);
            if (!is_object($status)) {
                return -1; // The sum would be incomplete
            }

            $translations = $status->translations ?? null;
            $count += is_countable($translations) ? count($translations) : 0;
        }

        return $count;
    }

    function get_help_text(): string
    {
        return _x('Pending translation updates (core, plugins and themes) in the WordPress website, -1 if unknown', 'Metric Help Text', 'prometheus-metrics-for-wp');
    }
}
