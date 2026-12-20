<?php

namespace WP_Prometheus_Metrics\metrics;
class Pending_Core_Updates_Metric extends Abstract_Gauge_Metric
{

    public function __construct()
    {
        parent::__construct('pending_updates_core');
    }

    function get_metric_value()
    {
        $status = get_site_transient('update_core');
        if (!is_object($status)) {
            return -1; // WordPress has not checked for updates (yet), or the result expired
        }

        // The installed version is listed as well (response "latest"). Several "upgrade"
        // offers (e.g. localized packages) are still a single update.
        foreach ((array)($status->updates ?? []) as $offer) {
            if (is_object($offer) && ($offer->response ?? null) === 'upgrade') {
                return 1;
            }
        }

        return 0;
    }

    function get_help_text(): string
    {
        return _x('Pending core update in the WordPress website (0 or 1), -1 if unknown', 'Metric Help Text', 'prometheus-metrics-for-wp');
    }
}
