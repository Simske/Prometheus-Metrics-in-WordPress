# Prometheus Metrics in WordPress

[![License](https://img.shields.io/badge/License-GPL%20v3-blue.svg)](http://www.gnu.org/licenses/gpl-3.0)

A WordPress plugin, based on [https://github.com/CodeAtCode/WPDB-Status](https://github.com/CodeAtCode/WPDB-Status).

Grafana dashboard avalaible on [official website](https://grafana.com/grafana/dashboards/11178), the `wp_info` data JSON for Grafana it's
available [here](https://github.com/CodeAtCode/Prometheus-Metrics-in-WordPress/pull/16#issuecomment-1464940620).

![](https://grafana.com/api/dashboards/11178/images/7117/image)

## Build project

* You need [Composer](https://getcomposer.org)
* Run `composer update -o`

## Settings

The plugin has a settings panel where you can configure what you need include the key.

## Prometheus

To add a new target:

```
  - job_name: "WordPress metrics"
    static_configs:
      - targets: ["domain.tld"]
    scrape_interval: "5m"
    metrics_path: "/wp-json/metrics"
    authorization:
      type: Bearer
      credentials: 'fg98dfgkj'
    params:
      users: ['yes']
      posts: ['yes']
      pages: ['yes']
      autoload: ['yes']
      transient: ['yes']
      user_sessions: ['yes']
      posts_without_content: ['yes']
      posts_without_title: ['yes']
      db_size: ['yes']
      pending_updates: ['yes']
    scheme: "https"
```

The key can be sent as `Authorization: Bearer <key>` header (as above) or as `prometheus` URL parameter
(`params: { prometheus: ['fg98dfgkj'] }`). Prefer the header: URLs end up in access logs and the Prometheus UI.
If your server runs PHP as CGI/FastCGI and drops the header, make sure the `.htaccess` passes it on
(WordPress' default rules contain `RewriteRule .* - [E=HTTP_AUTHORIZATION:%{HTTP:Authorization}]`).

### WordPress customization

This plugin includes a hook to append new metrics: `prometheus_custom_metrics`

## URL parameters

### Enable all

`all=yes` enables all of the default filters at once

### Enable or disable specific metrics

See the included page at `Tools` -> `Site Health` -> `Prometheus` with specific metric parameters.

### Pending updates

* `wp_pending_updates_core` (0 or 1), `wp_pending_updates_plugins`, `wp_pending_updates_themes` and
  `wp_pending_updates_translations` (core, plugin and theme translations) are read from WordPress' update
  transients. They report `-1` if WordPress has not checked for updates yet, or the result expired
  (for translations: if any of the three is missing).
* `wp_update_check_timestamp_seconds{type="core|plugin|theme"}` is the Unix time of the last update check.
  A type is left out if its result is missing. Use it to notice when the update check stops running,
  e.g. because WP-Cron is broken.

## Changelog

### 3.2.0 ###

* Metrics
    * Added `wp_pending_updates_core` and `wp_update_check_timestamp_seconds`
    * Pending update metrics report `-1` instead of `0` (and a PHP warning) if the update status is unknown
    * `wp_pending_updates_translations` counts core and theme translations too
    * `wp_pending_updates_plugins` reads the update transient directly, no `wp-admin/includes/plugin.php` needed
* The key can be sent as `Authorization: Bearer <key>` header instead of the `prometheus` URL parameter
* Fixed PHP 8.1+ deprecations (`FILTER_SANITIZE_STRING`, `md5(null)`)

### 3.1.x ###

* Metrics
    * Added / Improved metrics for more technical insights (DB, PHP, WordPress)
* Site Health Check
    * Added section with InfluxDB Task example
* Some cleanup

### 3.0.x ###

* Use Prometheus Client PHP lib to make sure, the format is correct (https://github.com/promphp/prometheus_client_php)
* Removed "legacy" metrics
* Fixed warnings

### 2.1 ###

* Seperated host and schema (and port)
* Added metric for writing temporary file into uploads folder
* Disabled legacy metrics by default (to avoid warnings in the logs)
    * Enable it, by adding `define('PROMETHEUS_INCLUDE_LEGACY_METRICS', true);` to `wp-config.php`

### 2.0 ###

* **Major rewrite, which may break your current metrics!**
* Requires at least WordPress 5.6 and PHP 7.3
    * Added PHP 8.0 polyfill
* Use 'gauge' instead of 'counter'
    * Define `PROMETHEUS_LEGACY_TYPE` with true to change this
* Added more metrics
    * You can add custom metrics by implementing WP_Prometheus_Metrics\Metric
* Added timestamps to metrics
* Metrics will be cached for 1h by default (use filter `prometheus-metrics-for-wp/timeout` to change this)
* Seperated metrics for different post types
* Site health check integration
    * View url for endpoint
    * Ability to generate authentication keys

**Legacy support**

To use 'counter' instead of 'gauge', add the following to your `wp-config.php`

```php
define('PROMETHEUS_LEGACY_TYPE', true);
```
