<?php

namespace WP_Prometheus_Metrics\metrics;
class Pending_Plugin_Updates_Metric extends Abstract_Gauge_Metric
{

    public function __construct()
    {
        parent::__construct('pending_updates_plugins');
    }

    function get_metric_value()
    {
        $status = get_site_transient('update_plugins');
        if (!is_object($status)) {
            return -1; // WordPress has not checked for updates (yet), or the result expired
        }

        $response = $status->response ?? null;

        return is_countable($response) ? count($response) : 0;
    }

    function get_help_text(): string
    {
        return _x('Pending plugin updates in the WordPress website, -1 if unknown', 'Metric Help Text', 'prometheus-metrics-for-wp');
    }
}
