=== Juslintek CDN ===
Contributors: juslintek
Tags: cdn, performance, cache busting, cloudflare, assets
Requires at least: 6.0
Tested up to: 7.1
Requires PHP: 8.1
Stable tag: 1.0.0
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Asset URL rewriting, content-hash cache busting, and a one-click CDN purge API.

== Description ==

Juslintek CDN rewrites static asset URLs to your configured CDN hostname, adds content-hash cache busting, and provides an edge purge integration for Cloudflare, BunnyCDN, KeyCDN, or a custom purge webhook.

**Features:**

* Rewrite static asset and upload URLs to your CDN host
* Content-hash fingerprinting (`?v=...`) for cache busting
* One-click purge for Cloudflare, BunnyCDN, KeyCDN, or a generic webhook
* Authenticated REST purge endpoint (`juslintek-cdn/v1/purge`)
* Automatic purge integration via the `juslintek_cache_purge_all` hook
* WP-CLI support (`wp juslintek-cdn`)

== Installation ==

1. Upload the plugin folder to `/wp-content/plugins/juslintek-cdn/`.
2. Activate the plugin through the **Plugins** menu in WordPress.
3. Configure your CDN URL and purge provider under **Settings -> Juslintek CDN**.

== Frequently Asked Questions ==

= Does this plugin make external HTTP requests? =

Only to the CDN provider API or purge webhook that you explicitly configure in the settings when triggering a cache purge. The plugin does not phone home or send analytics.

= Where do I get support? =

Open an issue on the plugin's [GitHub repository](https://github.com/juslintek/juslintek-cdn).

== Third-Party Services ==

This plugin connects to CDN provider APIs when you configure purge credentials and trigger a cache purge.

= Cloudflare =

Used for zone purge API calls (`api.cloudflare.com`) when configured as your CDN provider.
* [Terms of Service](https://www.cloudflare.com/terms/)
* [Privacy Policy](https://www.cloudflare.com/privacypolicy/)

= BunnyCDN =

Used for pull zone purge API calls (`api.bunny.net`) when configured as your CDN provider.
* [Terms of Service](https://bunny.net/tos/)
* [Privacy Policy](https://bunny.net/privacy/)

= KeyCDN =

Used for zone purge API calls (`api.keycdn.com`) when configured as your CDN provider.
* [Terms of Service](https://www.keycdn.com/terms)
* [Privacy Policy](https://www.keycdn.com/privacy)

No data is sent to any external service unless you explicitly configure a CDN provider and credentials in the plugin settings.

== Changelog ==

= 1.0.0 =
* Initial public release.

== Upgrade Notice ==

= 1.0.0 =
Initial public release.
