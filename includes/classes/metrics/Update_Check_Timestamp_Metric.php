<?php

namespace WP_Prometheus_Metrics\metrics;

/**
 * When WordPress last checked for updates. Shows when the update check stops running (e.g. broken WP-Cron).
 */
class Update_Check_Timestamp_Metric extends Abstract_Metric
{

    public function __construct()
    {
        parent::__construct('update_check_timestamp_seconds');
    }

    function get_help_text(): string
    {
        return _x('Unix time of the last update check by type', 'Metric Help Text', 'prometheus-metrics-for-wp');
    }

    function internal_add_metric($registry): void
    {
        $labels = $this->get_metric_labels();
        $labels['type'] = false;

        $gauge = $registry->getOrRegisterGauge($this->namespace, $this->metric_name, $this->get_help_text(), array_keys($labels));

        foreach (['core' => 'update_core', 'plugin' => 'update_plugins', 'theme' => 'update_themes'] as $type => $transient) {
            $status = get_site_transient($transient);
            $last_checked = is_object($status) ? ($status->last_checked ?? null) : null;
            if (is_numeric($last_checked)) {
                $labels['type'] = $type;
                $gauge->set($last_checked, array_values($labels));
            }
        }
    }
}
