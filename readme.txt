=== Membership & User Roles for WooCommerce (Automatic Role Changer) ===
Contributors: DaveFX
Donate link: https://paypal.me/davefx
Tags: membership, user roles, subscriptions, access control, restrict content
Requires at least: 6.2
Requires PHP: 8.0
Tested up to: 7.2
Stable tag: 20261212.1
License: GPLv3
License URI: http://www.gnu.org/licenses/gpl-3.0.html
Plugin URI: https://davefx.com/en/dfx-automatic-role-changer-for-woocommerce/

Sync user roles with memberships and subscriptions. Grant access on purchase, revoke on expiry, and restrict your store by role.

== Overview ==

The Membership & User Roles for WooCommerce plugin automates the assignment of user roles based on product purchases. This powerful tool streamlines store management by ensuring users are automatically assigned the appropriate roles, enhancing membership sites, subscription-based models, and more.

It also bridges [MemberPress](https://memberpress.com/) to WordPress roles: a membership's state drives the role, continuously, so access granted in MemberPress is reflected wherever your site checks roles.

== Features ==

* Automatically assign roles to users upon product purchase.
* Integrates seamlessly with WooCommerce.
* Syncs [MemberPress](https://memberpress.com/) membership state to WordPress roles, continuously — the direction other integrations don't cover. The free version syncs one membership level.
* *Premium*: Supports the definition of different roles for variations in variable products.
* *Premium*: Allows defining, per product, a role validity period in days after the purchase, so the role granted in the purchase will be automatically removed after that period.
* *Premium*: Supports role management tied to subscription products, supporting [WooCommerce Subscriptions](https://woocommerce.com/products/woocommerce-subscriptions/), [YITH WooCommerce Subscription](https://wordpress.org/plugins/yith-woocommerce-subscription/) and [WP Swings Subscriptions for WooCommerce](https://wordpress.org/plugins/subscriptions-for-woocommerce/).
* *Premium*: Allows defining multiple roles per product.
* *Premium*: Unlimited MemberPress levels, several roles per membership, and mapping of every membership state (pending, active, suspended, cancelled, expired).
* *Premium*: Restricts your store by role — hides products and categories from the catalog and search, denies direct URL access, blocks add-to-cart, and sets per-role prices, payment gateways and shipping methods.
* *Premium*: Retroactive sync — a batched admin tool that gives existing customers the roles their past orders, memberships and subscriptions should have granted, for stores that configured roles after selling or migrated from another platform. Safe to re-run.

== Installation ==

= Prerequisites =

* WordPress 6.2 or higher.
* WooCommerce 8.0 or higher (tested up to version 11.3).

= Steps =

* Download the plugin from the WordPress Plugin Directory.
* Log in to your WordPress admin dashboard.
* Navigate to Plugins > Add New.
* Click Upload Plugin, then select the plugin file.
* Click Install Now, then Activate Plugin.

== Configuration ==

= Setting Up Role Assignments =

* Edit a product from your catalog.
* Choose the role (or several roles *PREMIUM*) to assign when the product is purchased.
* *Premium*: Define a role validity period in days after the purchase.
* In WooCommerce > Settings > Products you can configure advanced settings to fine-tune role assignments, such as defining if the new role must be added to the user, or if the new role should just replace the previous one.
* Save changes.

The [user manual](https://davefx.com/en/wordpress-plugins/dfx-automatic-role-changer-for-woocommerce/manual/) explains every setting step by step, with screenshots. It is also available [in Spanish](https://davefx.com/es/plugins-de-wordpress/dfx-automatic-role-changer-para-woocommerce/manual/).

== Premium Features ==

= Define Role Validity Periods =

The premium version allows defining a role validity period in days after the purchase. The role granted in the purchase will be automatically removed after that period.

= Manages roles following the lifecycle of subscription products =

The premium version supports advanced functionality for subscription products, supporting [WooCommerce Subscriptions](https://woocommerce.com/subscriptions/), [YITH WooCommerce Subscription](https://wordpress.org/plugins/yith-woocommerce-subscription/) and [WP Swings Subscriptions for WooCommerce](https://wordpress.org/plugins/subscriptions-for-woocommerce/), assigning roles based on subscription status:

* Active: Assigns a role when a subscription is activated.
* Suspended: Updates the user role if a subscription is suspended, or is waiting for renewal.
* Cancelled: Removes or changes roles when a subscription ends.

= How to Enable =

* Purchase the premium version of the plugin via the [official site](https://davefx.com/en/dfx-automatic-role-changer-for-woocommerce/)
* Upload and activate the premium plugin.
* Navigate to WooCommerce > Settings > Role Changer.
* Enable subscription-based role assignments.

== Frequently Asked Questions ==

= 1. What happens if a user purchases multiple products with different role assignments? =

The plugin can be configured to add roles, or to replace roles.

* If the plugin is configured to replace roles, the user will remain with the last-assigned role.
* If the plugin is configured to add roles, all the roles will be assigned to the user. We recommend using a plugin like "Members" to manage multiple roles per user.

= 2. What happens if a user purchases a product granting a role several times? =

In the Premium version, the validity period for a purchase is added to the previously existing one.

= 3. Can I assign multiple roles to a single product? =

In the Premium version you can assign multiple roles. Users will gain all assigned roles upon purchase.

= 4. How do I upgrade to the premium version? =

Visit the [official plugin page](https://davefx.com/en/dfx-automatic-role-changer-for-woocommerce/) to purchase the premium version. After purchasing, install and activate it like the free version.

= 5. Is there a user manual? =

Yes. The [user manual](https://davefx.com/en/wordpress-plugins/dfx-automatic-role-changer-for-woocommerce/manual/) covers every feature, free and premium, with screenshots: role assignment, expiring roles, subscriptions, MemberPress, store restrictions by role and the retroactive sync. There is also a [Spanish version](https://davefx.com/es/plugins-de-wordpress/dfx-automatic-role-changer-para-woocommerce/manual/).

== Troubleshooting ==

= Common Issues =

*Issue: Role changes are not applied after purchase.*

Solution: Ensure the plugin is activated and configured correctly under WooCommerce > Settings > Role Changer.

*Issue: Subscription-based role changes are not working.*

Solution: Verify that the premium version is installed and active.

*Issue: Conflicts with other plugins.*

Solution: Disable other role management plugins to check for compatibility issues.

== Screenshots ==

1. Choosing the role a product grants: "Assigned Role", in the General tab of the product's Product data box.

== External services ==

The plugin assigns roles without any external service. Two appear only in the cases described below.

= Freemius =

[Freemius](https://freemius.com/) handles licensing, the paid plans and updates of the premium version. Nothing is sent to it unless one of the following happens.

* **You opt in.** On activation, an administrator is offered "Allow & Continue" or "Skip". Skipping sends nothing. Allowing sends that WordPress user's first name, last name and email address; the site's homepage URL and title, its language, and the WordPress and PHP versions; the plugin and SDK versions; and, from then on, whether the plugin is active, deactivated or uninstalled. The list of installed plugins and themes (names, slugs, versions, and whether each is active) is sent too unless you switch it off: it is a separate, optional permission on the opt-in screen. No newsletter subscription is requested.
* **You activate a premium licence key.** The key, the homepage URL, the plugin and SDK versions, and whether the plugin is active are sent, so the licence can be checked and updates delivered only to the sites you authorise. Sending the site title, language, WordPress and PHP versions, and the plugins and themes list is optional at this point; the plugins and themes list starts switched off.
* **You answer the deactivation survey and later delete the plugin.** The survey is shown on deactivation and sent when the plugin is deleted. If you never opted in and tick "Anonymous feedback", only the reason you chose, up to 128 characters of any text you typed and an anonymous site identifier are sent. If you submit it without ticking that box, the plugin opts you in at that moment and sends everything listed for opting in above. If you skip the survey, nothing is sent.

Once you have opted in or activated a licence, the SDK keeps that information up to date with Freemius periodically. You can opt out later from the plugin's account page. Freemius's [terms](https://freemius.com/terms/) and [privacy policy](https://freemius.com/privacy/) cover what it does with this data.

= The "More plugins" section =

The "More plugins" section of the plugin's settings (WooCommerce → Settings → Products) lists the author's other plugins from a list included in this plugin; nothing is downloaded. When an administrator opens it, the browser shows those plugins' icons from WordPress.org (ps.w.org), as WordPress's own plugin installer does.

== Support ==

Most questions are answered in the [user manual](https://davefx.com/en/wordpress-plugins/dfx-automatic-role-changer-for-woocommerce/manual/) ([Spanish version](https://davefx.com/es/plugins-de-wordpress/dfx-automatic-role-changer-para-woocommerce/manual/)). For anything else, visit the plugin support forum.

== License ==

This plugin is distributed under the GNU General Public License v3. For details, refer to the license file included with the plugin.

== Credits ==

Author: David Marín Carreño

Website: [https://davefx.com/en/wordpress-plugins](https://davefx.com/en/wordpress-plugins)

== Changelog ==

= 20261212.1 =

* *Premium*: a product restricted to some roles opened as a 404 for everyone else even when "Redirect to the shop" was chosen. Its address now resolves to the product again, so the visitor is sent to the shop as configured.
* *Premium*: a guest redirected away from a restricted product now sees the "You don't have access to that product." notice in the shop. It was lost because WooCommerce had not started a session for the guest yet.
* *Premium*: the role selectors on MemberPress memberships are now searchable selectors in which each role can be removed with its own ×.
* Role names in the product fields, the restriction settings and the order notes now appear translated, as they do in the Users screen, and the "Assigned Role" label can be translated too.

= 20261212 =

* *Premium*: the "Restrict to roles" field on products and product categories is now a searchable selector in which each role can be removed with its own ×. With a plain list, taking off the last role needed a Ctrl+click (Cmd+click on a Mac), which made a restriction look impossible to clear.

= 20261205 =

* The "More plugins" section no longer downloads anything: the list of the author's other plugins now comes only from a copy included in the plugin, so opening it makes no request to davefx.com. The list cached by earlier versions is deleted. The "External services" section of this readme is updated to match.

= 20261202 =

* *Premium*: the retroactive sync now also goes through past paid orders. Customers get the role set on the products they already bought, which covers stores that configured roles after selling for a while and stores migrated from another platform, where the orders came across but the roles did not. It follows the "grant moment" setting (a processing order counts only if roles are granted on payment or on processing), replays the oldest orders first so replace mode ends on the latest purchase, and only grants, never removes. Roles with an expiry period are skipped, because their expiry would otherwise start counting from today. Guest orders are skipped too, since there is no user to give the role to. An optional "Only orders placed since" date limits it to recent orders, for stores where roles were removed by hand from customers who bought long ago.

= 20261201 =

* The "More plugins" section now loads its styles through WordPress's style queue instead of printing a `<style>` tag in the page.

= 20261121 =

* New "More plugins" section in WooCommerce → Settings → Products, beside General and Inventory, listing the author's other plugins. It downloads that list from davefx.com only when an administrator opens it, at most once a week. There are no new menu entries, notices or banners.
* The readme now has an "External services" section explaining exactly what is sent to Freemius and to davefx.com, when, and under which conditions.

= 20261008 =

**Security fix. Please update.**

* Only users who can change other users' roles can now choose which role a product, variation or MemberPress membership grants, and only among the roles they could assign themselves. Until now anyone who could edit products (a Shop Manager, for instance) could set a product to grant Administrator and then buy it. A Shop Manager can now pick Customer (plus any role you allow through WooCommerce's `woocommerce_shop_manager_editable_roles` filter); administrators can pick any role. The check also covers the WooCommerce REST API, the CSV importer and product duplication, not just the product screen.
* Roles already configured are kept: a Shop Manager saving a product will not wipe the role an administrator set, and can still remove it.
* If Shop Managers or other non-administrators edit products on your site, take a minute to check that no product grants a role it should not.
* Freemius SDK: the add-on title on the add-ons screen is now escaped.

= 20261007 =

**Security fix for "Replace Roles" mode. Please update.**

*What was wrong:* since 20260826, Replace Roles mode keeps the roles other plugins give a user (see that version's notes). To do so it remembered those roles, and it kept remembering them even after the other plugin had taken them away. So a role that had been legitimately revoked could come back on the user's next purchase of a role-mapped product... including Administrator, if some other mechanism had once made that user an administrator and later removed it.

*Who is affected:* only sites using Replace Roles mode on versions 20260826, 20260827 or 20260828, and only for a user who had a role revoked by something other than this plugin while this plugin was managing their roles. The default "Add/Remove Roles" mode was never affected.

*What changed:* a role this plugin did not grant is now kept only while the user actually holds it. The moment it leaves the user (whoever removes it) it is forgotten, and it is never put back. Administrator is never remembered at all, and the `dfx_woo_role_changer_foreign_roles` filter can no longer add a role the user does not have.

*What you should do:* if you used Replace Roles mode on one of the affected versions, take a quick look at Users → Administrators after updating and make sure everyone on that list should be there.

Thanks to Azgnt for reporting this through the Wordfence bug bounty program.

* Freemius SDK updated to 2.13.5, a security release that fixes several low-severity issues in the SDK itself.

= 20260828 =

* No changes to the plugin itself. Development tooling only: tests and releases now run on the developer's machine while the CI service is unavailable.

= 20260827 =

* *Premium*: restricting a product category now hides the category itself, not only the products in it. Until now a restricted category still appeared in category widgets, menus and any other listing, and its archive URL still opened — to a page with no products, but a real page carrying the category name. Restricted categories are now excluded from category listings and their archive is denied the same way a restricted product URL is, honouring the same 404-or-redirect setting.
* This makes a "members-only catalogue" work as expected: give the category a role, and everyone else stops seeing both the products and the category.

= 20260826 =

**Behaviour change in "Replace Roles" mode. Read this if you use that mode.**

*What changed:* until now, granting a role in Replace Roles mode wiped every role the user had. From this version it replaces only the roles this plugin granted, plus the role the user had when the plugin first acted on them. Any role a *different* plugin gave the user is kept.

*Why:* wiping everything destroyed roles other plugins were actively managing — WooCommerce Subscriptions' subscriber role, Members, MemberPress, anything that assigns roles. The other plugin restored its role on its next event, this one wiped it again on the next grant, and the two fought indefinitely. The user's role ended up depending on which plugin ran last.

*What you will notice:* if this is the only plugin managing roles on your site, nothing changes at all. If another one is, its roles now survive instead of disappearing.

*If you actually want a single role and nothing else*, a site can restore the old behaviour with the new `dfx_woo_role_changer_foreign_roles` filter, returning an empty array.

No provider is detected or named: a role counts as foreign simply because this plugin never granted it.

= 20260824 =

* *Premium*: the retroactive sync now covers subscriptions, not just MemberPress. If you configure a role on a subscription product today, your existing subscribers get it on the next run instead of waiting for their subscription to change status, which on an annual plan can be months away. Works with WooCommerce Subscriptions, YITH WooCommerce Subscription and Subscriptions for WooCommerce.
* *Premium*: the retroactive sync screen no longer requires MemberPress. It lists whichever sources are present and syncs from those.

= 20260822 =

* No functional changes. Tested with WooCommerce 11, so WooCommerce no longer shows its "untested with your version" notice.
* The test suite now runs against WooCommerce 11 as well, across the four supported PHP versions, so the declaration stays backed by CI rather than by a single run.

= 20260817 =

* The settings screen now describes what the premium version adds, including the store restriction by role and the retroactive sync. Those two live in premium-only files, so nothing about them was visible from the free version's admin.
* Spanish (es_ES and es_CL) translations updated for the new strings; both remain complete.

= 20260813 =

* No functional changes. This release only updates the compatibility declarations.
* Tested with WordPress 7.1.
* Raised the declared minimum WordPress version from 5.0 to 6.2. This is not a new restriction: the plugin already required WooCommerce 8.0, and WooCommerce 8.0 itself requires WordPress 6.2, so no install below 6.2 could ever have run it. The old value simply advertised a combination that does not exist.
* Added the `Requires Plugins: woocommerce` header, so WordPress 6.5 and later refuses activation when WooCommerce is missing instead of activating and failing later.
* Presentation fixes in this readme: paragraphs that were wrapped across several lines rendered as broken lines on the plugin page, MemberPress is now linked on first mention, and the MemberPress sync is listed with the free features rather than among the premium ones.

= 20260728 =

* Renamed the plugin to "Membership & User Roles for WooCommerce (Automatic Role Changer)". The slug, text domain and settings are unchanged, so nothing needs reconfiguring on update.
* New: syncs MemberPress membership state to WordPress roles, continuously. This is the direction the existing WooCommerce/MemberPress integrations don't cover. The free version syncs a single membership level while the membership is active.
* *Premium*: unlimited MemberPress levels, several roles per membership, and a mapping for every membership state (pending, active, suspended, cancelled, expired). Roles are granted when a membership enters a state and revoked when it leaves it. A role the user earned through an order is never revoked by the bridge.
* *Premium*: restrict your store by role. Restricted products and categories are hidden from the catalog and from search, their URLs are denied (404 or a redirect to the shop, configurable), add-to-cart is blocked, and prices, payment gateways and shipping methods can each be limited per role. Users who can manage WooCommerce are never restricted.
* *Premium*: retroactive sync. An admin tool under WooCommerce that aligns the roles of members who already existed before the mapping was configured. It runs in batches with a progress bar, resumes where it left off if the page is reloaded, and is safe to run more than once.
* Added Spanish (es_ES and es_CL) translations, complete for every string.
* Fixed a translatable string that carried no text domain, so its translation was never applied.
* Numbered the placeholders in three order-note strings that had unnumbered ones, so translators can reorder them.
* Added an end-to-end test suite driven against a real WordPress with MemberPress installed, alongside the existing unit tests.

= 20260522.3 =

* Widened the supported WooCommerce range: now works on WC 8.0+ (previously implicitly required WC 9.5+). Inlined the `Automattic\WooCommerce\Enums\OrderStatus` constants to plain strings and gated `Automattic\WooCommerce\Utilities\OrderUtil` with `class_exists`, so older WooCommerce installs no longer fatal-error.
* CI now also runs the test suite against WooCommerce 8.0, 9.5, and 10.7 in addition to the four PHP versions.

= 20260522.2 =

* Bumped the declared WooCommerce requirement to match the code: now requires WC 9.4+ (was `3.0`, but the plugin uses the `Automattic\WooCommerce\Enums\OrderStatus` enum which only exists in WC 9.x+). Tested up to WC 10.7.
* *Premium*: Guarded the role-assignment `$_POST` read with `isset()` so saving a product without the role field no longer throws a PHP 8 warning.
* *Premium*: Removed unreachable code in `extract_validity_from_role` (multi-grant aggregation actually happens upstream in `add_expiration_to_roles`).
* Removed the unused `add_settings_tab()` method.
* CI now runs the test suite across PHP 8.0, 8.1, 8.2, and 8.3.

= 20260522.1 =

* *Premium*: Fixed the "Multiple expiration mode" setting that was silently non-functional in the admin UI (the setting array was missing the `id` field, so WooCommerce never persisted it). The min/max option labels were also swapped — they now match the underlying behavior.
* Fixed a race in *replace_roles* mode when a single user has two or more active role-granting orders. The plugin now tracks managed roles separately so subsequent grants don't overwrite the user's original roles, and refunds restore the right state regardless of the order in which they happen.
* Declared a minimum PHP version (8.0) in the plugin header.
* Fixed the `Domain Path` plugin header (was `/lang`, the directory is `/languages`).
* *Premium*: User display names and URLs are now HTML-escaped in order notes.
* Declared previously-dynamic properties on the premium class (avoids the PHP 8.2 deprecation notice).

= 20260522 =

* Fixed a deprecated Action Scheduler API call (`next()` → `get_date()`).
* Defensive iteration over the user subscription list returned by YITH WooCommerce Subscription, preventing rare fatal errors on role unassignment.
* Null-order guard in the internal `dfx_woo_role_changer_role_maybe_assigned` action so subscription paths no longer fatal when the associated order isn't available.
* *Premium*: Fixed the Subscriptions For WooCommerce (WP Swings) integration under HPOS. Subscription status changes weren't triggering role assignments because the plugin was listening on hooks that don't fire under HPOS; switched to `woocommerce_new_order` / `woocommerce_update_order`.
* Added a PHPUnit integration test suite covering the free and premium paths, including all three supported subscription providers.

= 20260521 =

* Upgraded Freemius SDK from 2.11.0 to 2.13.1.
* Marked plugin as tested with WordPress 7.0.

= 20250325 =

* *Premium*: Added support for definition of roles in variations of variable products.
* *Premium*: In case of having one order with several products granting the same role, we can now select how to calculate the validity period (if defined).

= 20250204 =

* The role selector is now rendered as a Select2 dropdown, allowing an easier selection of roles.
* *Premium*: Added support for roles with a validity period. The role granted in the purchase will be automatically removed after that period.
* *Premium*: Added support for multiple roles per product.

= 20250203 =

* *Premium*: Added support for manage roles for [YITH Subscription for WooCommerce](https://wordpress.org/plugins/yith-woocommerce-subscription/) and [WP Swings Subscriptions for WooCommerce](https://wordpress.org/plugins/subscriptions-for-woocommerce/).

= 20250130 =

* If the plugin is configured to replace roles (not adding them), now we won't ever replace the administrator role after a purchase if the user had this role before the purchase.

= 20250127 =

* Upgrading Freemius SDK

= 20250122 = 

* Changed Freemius installation path.

= 20250121 =

* *Premium Feature* Added new premium features to allow the role to be assigned/deassigned according a WooCommerce subscription lifecycle.
* Added messages to promote the premium features.

= 20240616 =

* Added new settings page into WooCommerce Products admin page.
* Adding new feature to select when the role must be assigned to the user.
* Adding new mode selection, to determine if the new role must be added to the user or if the new role just should replace any previous role.
* Added code to be executed if the order gets cancelled or refunded, to remove the role from the user.

= 20240319 =

* Marking compatibility with HPOS.

= 20201115 =

* Initial release


