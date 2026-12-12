<?php

/**
 * Plugin Name: Membership & User Roles for WooCommerce (Automatic Role Changer)
 * Description: Sync user roles with memberships and subscriptions. Grant access on purchase, revoke on expiry, and restrict your store by role.
 * Version:     20261212.1
 * Author:      David Marín Carreño
 * Author URI:  https://davefx.com
 * Text Domain: dfx-woo-role-changer
 * Domain Path: /languages
 *
 * Requires at least: 6.2
 * Requires Plugins: woocommerce
 *
 * Requires PHP: 8.0
 *
 * WC requires at least: 8.0
 * WC tested up to: 11.0
 *
 * This program is free software; you can redistribute it and/or modify it under the terms of the GNU
 * General Public License as published by the Free Software Foundation; either version 3 of the License,
 * or (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful, but WITHOUT ANY WARRANTY; without
 * even the implied warranty of MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 *
 * You should have received a copy of the GNU General Public License along with this program; if not,
 * write to the Free Software Foundation, Inc., 51 Franklin St, Fifth Floor, Boston, MA 02110-1301 USA
 *
 * @package   DFX-Woo-Role-Changer
 * @version   20261212.1
 * @author    David Marín Carreño <davefx@davefx.com>
 * @copyright Copyright (c) 2020-2025 David Marín Carreño
 * @link      https://davefx.com
 * @license   http://www.gnu.org/licenses/gpl-3.0.html
 *
 */
defined( 'ABSPATH' ) or die( 'No script kiddies please!' );
const DFX_WOO_ROLE_CHANGER_VERSION = '20261212.1';
if ( function_exists( 'dfx_woo_role_changer_fs' ) ) {
    dfx_woo_role_changer_fs()->set_basename( false, __FILE__ );
} else {
    if ( !function_exists( 'dfx_woo_role_changer_fs' ) ) {
        // Create a helper function for easy SDK access.
        function dfx_woo_role_changer_fs() {
            global $dfx_woo_role_changer_fs;
            if ( !isset( $dfx_woo_role_changer_fs ) ) {
                // Include Freemius SDK.
                require_once dirname( __FILE__ ) . '/freemius/start.php';
                $dfx_woo_role_changer_fs = fs_dynamic_init( array(
                    'id'               => '17666',
                    'slug'             => 'dfx-woo-role-changer',
                    'type'             => 'plugin',
                    'public_key'       => 'pk_723cc0fd3221fd990e5aeda69cab4',
                    'is_premium'       => false,
                    'premium_suffix'   => 'Premium',
                    'has_addons'       => false,
                    'has_paid_plans'   => true,
                    'menu'             => array(
                        'first-path' => 'plugins.php',
                        'contact'    => false,
                        'support'    => false,
                    ),
                    'is_live'          => true,
                    'is_org_compliant' => true,
                ) );
            }
            return $dfx_woo_role_changer_fs;
        }

        // Init Freemius.
        dfx_woo_role_changer_fs();
        // Signal that SDK was initiated.
        do_action( 'dfx_woo_role_changer_fs_loaded' );
    }
}
if ( !class_exists( 'DfxWooRoleChanger' ) ) {
    /**
     * Singleton class for setting up the plugin.
     *
     * @since  1.0.0
     */
    final class DfxWooRoleChanger {
        public $plugin_name = '';

        public const PLUGIN_DIR_PATH = __DIR__;

        private const MORE_PLUGINS_SECTION = 'dfx_wrc_more_plugins';

        public $PLUGIN_DIR_URL;

        /**
         * True while replace mode rewrites a user's roles, so that
         * forget_revoked_foreign_roles() ignores our own set_role().
         *
         * @var bool
         */
        private $rewriting_roles = false;

        /**
         * Returns the instance.
         *
         * @return DfxWooRoleChanger
         */
        public static function get_instance() {
            static $instance = null;
            if ( is_null( $instance ) ) {
                $instance = new self();
            }
            return $instance;
        }

        /**
         * Constructor method.
         *
         * @return void
         * @since  1.0.0
         */
        private function __construct() {
            $this->PLUGIN_DIR_URL = plugin_dir_url( __FILE__ );
            // Set plugin file, removing the need to use __FILE__
            if ( strpos( __FILE__, WP_PLUGIN_DIR ) !== false ) {
                $this->plugin_name = str_replace( WP_PLUGIN_DIR . '/', '', wp_normalize_path( realpath( __FILE__ ) ) );
            } else {
                $this->plugin_name = $this->get_plugin_path_with_symlinks();
            }
            $this->registerHooks();
            // MemberPress bridge. Ships in both builds — it gates itself on
            // MemberPress being present, and on Freemius for its premium parts.
            require_once dirname( __FILE__ ) . '/dfx-woo-role-changer-memberpress.php';
            // The "More plugins" section. Shared by every DaveFX plugin, and in both
            // builds; only the newest bundled copy of the library is loaded.
            require_once dirname( __FILE__ ) . '/libraries/dfx-plugin-showcase/load.php';
        }

        function get_plugin_path_with_symlinks() {
            // Resolve the real path of the current file (__FILE__)
            $current_file_realpath = wp_normalize_path( realpath( __FILE__ ) );
            // Get the list of all plugins
            $all_plugins = get_plugins();
            foreach ( $all_plugins as $plugin_file => $plugin_data ) {
                // Get the path of the plugin's main file
                $plugin_main_file = WP_PLUGIN_DIR . '/' . $plugin_file;
                // Resolve the real path of the plugin's main file
                $plugin_main_file_realpath = wp_normalize_path( realpath( $plugin_main_file ) );
                // Compare the real paths of the current file and the plugin directory
                if ( strpos( $current_file_realpath, wp_normalize_path( dirname( $plugin_main_file_realpath ) ) ) === 0 ) {
                    return $plugin_file;
                    // Return the plugin name
                }
            }
            return null;
        }

        /**
         * Register hooks
         *
         * @return void
         * @since 1.0.0
         */
        private function registerHooks() {
            add_action( 'plugins_loaded', [$this, 'load_i18n'] );
            add_action(
                'remove_user_role',
                [$this, 'forget_revoked_foreign_roles'],
                10,
                1
            );
            add_action(
                'set_user_role',
                [$this, 'forget_revoked_foreign_roles'],
                10,
                1
            );
            add_filter(
                'add_post_metadata',
                [$this, 'guard_role_meta_add'],
                10,
                4
            );
            add_filter(
                'update_post_metadata',
                [$this, 'guard_role_meta_update'],
                10,
                4
            );
            add_filter(
                'update_post_metadata_by_mid',
                [$this, 'guard_role_meta_update_by_mid'],
                10,
                4
            );
            $grant_moments = $this->get_current_grant_moment();
            if ( in_array( 'on_payment', $grant_moments, true ) ) {
                add_action(
                    'woocommerce_payment_complete',
                    [$this, 'role_assignment'],
                    0,
                    1
                );
                add_filter(
                    'woocommerce_order_refunded',
                    [$this, 'role_unassignment'],
                    0,
                    2
                );
            }
            if ( in_array( 'on_processing', $grant_moments, true ) ) {
                add_action(
                    'woocommerce_order_status_processing',
                    [$this, 'role_assignment'],
                    0,
                    1
                );
                add_action(
                    'woocommerce_order_status_processing_to_refunded',
                    [$this, 'role_unassignment'],
                    0,
                    2
                );
                add_action(
                    'woocommerce_order_status_processing_to_cancelled',
                    [$this, 'role_unassignment'],
                    0,
                    2
                );
                add_action(
                    'woocommerce_order_status_processing_to_on-hold',
                    [$this, 'role_unassignment'],
                    0,
                    2
                );
            }
            if ( in_array( 'on_completed', $grant_moments, true ) ) {
                add_action(
                    'woocommerce_order_status_completed',
                    [$this, 'role_assignment'],
                    0,
                    1
                );
            }
            if ( in_array( 'on_completed', $grant_moments, true ) || in_array( 'on_processing', $grant_moments, true ) ) {
                add_action(
                    'woocommerce_order_status_completed_to_refunded',
                    [$this, 'role_unassignment'],
                    0,
                    2
                );
                add_action(
                    'woocommerce_order_status_completed_to_cancelled',
                    [$this, 'role_unassignment'],
                    0,
                    2
                );
                add_action(
                    'woocommerce_order_status_completed_to_on-hold',
                    [$this, 'role_unassignment'],
                    0,
                    2
                );
            }
            // If it's a call to the backend and not an ajax call
            if ( is_admin() && !defined( 'DOING_AJAX' ) ) {
                add_action( 'woocommerce_product_options_general_product_data', [$this, 'add_role_assignment_option'] );
                add_action(
                    'woocommerce_process_product_meta',
                    [$this, 'save_role_assignment_option'],
                    10,
                    2
                );
                // Show notice in plugins.php
                add_filter( 'plugin_action_links_' . $this->plugin_name, [$this, 'add_settings_link'] );
                add_action( 'woocommerce_settings_tabs_products', [$this, 'render_settings_tab'] );
                add_action( 'woocommerce_update_options_products', [$this, 'update_settings'] );
                add_filter( 'woocommerce_get_sections_products', [$this, 'add_more_plugins_section'] );
                add_action( 'woocommerce_settings_products', [$this, 'render_more_plugins_section'], 20 );
            }
            add_action( 'before_woocommerce_init', function () {
                if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
                    \Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
                }
            } );
        }

        public static function subscriptions_enabled() {
            return class_exists( 'WC_Subscriptions' ) || class_exists( 'YITH_WC_Subscription' ) || class_exists( 'Subscriptions_For_WooCommerce' );
        }

        public static function is_subscription_product( $product_id ) {
            $is_subscriptions_product = false;
            if ( self::subscriptions_enabled() ) {
                if ( class_exists( 'WC_Subscriptions' ) ) {
                    $is_subscriptions_product |= WC_Subscriptions_Product::is_subscription( $product_id );
                }
                if ( class_exists( 'YITH_WC_Subscription' ) ) {
                    $is_subscriptions_product |= YITH_WC_Subscription()->is_subscription( $product_id );
                }
                if ( class_exists( 'Subscriptions_For_WooCommerce' ) ) {
                    $product = wc_get_product( $product_id );
                    $is_subscriptions_product |= wps_sfw_check_product_is_subscription( $product );
                }
            }
            return $is_subscriptions_product;
        }

        public function load_i18n() {
            $plugin_rel_path = dirname( plugin_basename( __FILE__ ) ) . '/languages/';
            load_plugin_textdomain( 'dfx-woo-role-changer', false, $plugin_rel_path );
        }

        /**
         * A role's name as the admin sees it ("Club member", translated), for order notes.
         * Falls back to the slug for a role that no longer exists.
         *
         * @param string $role Role slug.
         *
         * @return string
         */
        public static function role_label( $role ) {
            $names = self::role_names();
            return ( isset( $names[$role] ) ? $names[$role] : (string) $role );
        }

        /**
         * Every role's name in the admin's language, as the users list shows them. wp_roles()
         * holds them untranslated ("Customer" on a Spanish site).
         *
         * @return array Role slug => translated name, in wp_roles() order.
         */
        public static function role_names() {
            return array_map( 'translate_user_role', wp_roles()->get_names() );
        }

        /**
         * Roles the current user may configure a product or membership to grant.
         *
         * Configuring a role here hands it to whoever buys, the buyer included,
         * so it is the same act as changing a user's role and gets the same
         * check: the right to manage users at all (promote_users, or edit_users,
         * which is what WooCommerce gives Shop Managers), limited to
         * get_editable_roles(). WooCommerce narrows editable_roles for a Shop
         * Manager to customer (plus woocommerce_shop_manager_editable_roles)
         * and drops administrator for anyone who is not one, which is what
         * keeps a Shop Manager from selling themselves administrator. A role
         * that can only edit products gets nothing.
         *
         * Roles already stored on the object stay valid, so a user who cannot
         * grant them can still save the product without wiping an
         * administrator's configuration, or remove them.
         *
         * @param string $stored Comma-separated roles currently stored, if any.
         *
         * @return array Role slug => name, in wp_roles() order.
         */
        public static function grantable_roles( $stored = '' ) {
            $all = self::role_names();
            $allowed = array();
            if ( current_user_can( 'promote_users' ) || current_user_can( 'edit_users' ) ) {
                if ( !function_exists( 'get_editable_roles' ) ) {
                    require_once ABSPATH . 'wp-admin/includes/user.php';
                }
                $allowed = get_editable_roles();
            }
            $allowed += array_flip( self::split_roles( $stored ) );
            return array_intersect_key( $all, $allowed );
        }

        /**
         * @param mixed $value Comma-separated role list as stored in meta.
         *
         * @return string[]
         */
        private static function split_roles( $value ) {
            if ( !is_string( $value ) ) {
                return array();
            }
            return array_values( array_filter( array_map( 'trim', explode( ',', $value ) ), function ( $role ) {
                return $role !== '' && $role !== 'none';
            } ) );
        }

        private static function is_role_meta_key( $meta_key ) {
            return $meta_key === '_dfxwcrc_role_assignment' || strpos( (string) $meta_key, '_dfxwcrc_mepr_role_' ) === 0;
        }

        /**
         * The enforcement point for grantable_roles(), whatever the write path.
         *
         * The product form is not the only way in: the WooCommerce REST API
         * takes arbitrary meta_data, and so do the CSV importer and product
         * duplication. Checking here covers all of them.
         *
         * Writes with no logged-in user (WP-CLI, cron, code configuring a site)
         * are trusted, as WordPress itself does for its meta functions.
         *
         * @return bool|null Null to allow, false to refuse the write.
         */
        private function guard_role_meta(
            $object_id,
            $meta_key,
            $meta_value,
            $stored
        ) {
            if ( !self::is_role_meta_key( $meta_key ) || !is_user_logged_in() ) {
                return null;
            }
            $grantable = self::grantable_roles( $stored );
            foreach ( self::split_roles( $meta_value ) as $role ) {
                if ( !array_key_exists( $role, $grantable ) ) {
                    return false;
                }
            }
            return null;
        }

        public function guard_role_meta_add(
            $check,
            $object_id,
            $meta_key,
            $meta_value
        ) {
            if ( $check !== null || !self::is_role_meta_key( $meta_key ) ) {
                return $check;
            }
            return $this->guard_role_meta(
                $object_id,
                $meta_key,
                $meta_value,
                get_post_meta( $object_id, $meta_key, true )
            );
        }

        public function guard_role_meta_update(
            $check,
            $object_id,
            $meta_key,
            $meta_value
        ) {
            if ( $check !== null || !self::is_role_meta_key( $meta_key ) ) {
                return $check;
            }
            return $this->guard_role_meta(
                $object_id,
                $meta_key,
                $meta_value,
                get_post_meta( $object_id, $meta_key, true )
            );
        }

        public function guard_role_meta_update_by_mid(
            $check,
            $meta_id,
            $meta_value,
            $meta_key
        ) {
            if ( $check !== null ) {
                return $check;
            }
            $meta = get_metadata_by_mid( 'post', $meta_id );
            if ( !$meta ) {
                return null;
            }
            // The key may be changing too; guard whichever of the two is ours.
            $key = ( $meta_key ? $meta_key : $meta->meta_key );
            if ( !self::is_role_meta_key( $key ) ) {
                return null;
            }
            $stored = ( self::is_role_meta_key( $meta->meta_key ) ? $meta->meta_value : '' );
            return $this->guard_role_meta(
                $meta->post_id,
                $key,
                $meta_value,
                $stored
            );
        }

        public function add_role_assignment_option() {
            $options = self::grantable_roles( get_post_meta( get_the_ID(), '_dfxwcrc_role_assignment', true ) );
            $options = array_merge( [
                'none' => __( 'None', 'dfx-woo-role-changer' ),
            ], $options );
            echo '<div class="options_group">';
            $description = __( 'Role to be assigned to people purchasing this product.', 'dfx-woo-role-changer' );
            // If WooCommerce Subscriptions is installed, and this is a subscription product promote the Pro version
            if ( self::is_subscription_product( get_the_ID() ) ) {
                if ( dfx_woo_role_changer_fs()->is_not_paying() ) {
                    $description .= __( ' The premium version of the plugin supports assigning/deassigning roles based on product subscription status. ', 'dfx-woo-role-changer' );
                    $description .= sprintf( 
                        /* translators: %s: checkout URL */
                        __( '<a href="%s">Upgrade to Pro</a> to get this feature.', 'dfx-woo-role-changer' ),
                        dfx_woo_role_changer_fs()->checkout_url()
                     );
                }
            }
            woocommerce_wp_select( apply_filters( 'dfx_wrc_role_selector_args', array(
                'id'          => 'dfxwcrc_role_assignment',
                'value'       => get_post_meta( get_the_ID(), '_dfxwcrc_role_assignment', true ) ?? 'none',
                'label'       => __( 'Assigned Role', 'dfx-woo-role-changer' ),
                'desc_tip'    => true,
                'description' => $description,
                'options'     => $options,
                'class'       => 'wc-enhanced-select',
            ), get_the_ID() ) );
            do_action( 'dfx_woo_role_changer_product_options' );
            echo '</div>';
        }

        public function save_role_assignment_option( $id, $post ) {
            if ( !isset( $_POST['dfxwcrc_role_assignment'] ) ) {
                return;
            }
            $available_roles = self::grantable_roles( get_post_meta( $id, '_dfxwcrc_role_assignment', true ) );
            $assignment = apply_filters( 'dfx_wrc_product_new_role', sanitize_text_field( $_POST['dfxwcrc_role_assignment'] ) );
            if ( $assignment !== 'none' ) {
                if ( apply_filters(
                    'dfx_wrc_is_valid_role_value',
                    array_key_exists( $assignment, $available_roles ),
                    $assignment,
                    $available_roles
                ) ) {
                    update_post_meta( $id, '_dfxwcrc_role_assignment', $assignment );
                }
            } else {
                delete_post_meta( $id, '_dfxwcrc_role_assignment' );
            }
            do_action( 'dfx_woo_role_changer_product_options_save', $id, $post );
        }

        public function role_assignment( $order_id ) {
            $roles = [];
            $order = wc_get_order( $order_id );
            $order_product_items = $order->get_items();
            $user_id = $order->get_user_id();
            if ( !$user_id ) {
                return;
            }
            $user = new WP_User($user_id);
            foreach ( $order_product_items as $order_product_item ) {
                $role = get_post_meta( $order_product_item->get_product_id(), '_dfxwcrc_role_assignment', true );
                if ( !empty( $role ) && !empty( trim( $role ) ) ) {
                    $roles_for_product = explode( ',', $role );
                    foreach ( $roles_for_product as $role_for_product ) {
                        $role_for_product = trim( $role_for_product );
                        if ( $role_for_product !== 'none' && !empty( $role_for_product ) && !in_array( $role_for_product, $roles ) ) {
                            $roles[] = $role_for_product;
                        }
                    }
                }
                $roles = apply_filters(
                    'dfx_woo_role_changer_roles_for_product',
                    $roles,
                    $order_product_item,
                    $order
                );
            }
            if ( count( $roles ) == 0 ) {
                return;
            }
            foreach ( $roles as $new_role ) {
                //Apply appropriate role
                if ( $new_role && $new_role !== 'none' ) {
                    $this->maybe_add_role_to_user( $user, $new_role, $order );
                }
            }
        }

        public function role_unassignment( $order_id ) {
            $order = wc_get_order( $order_id );
            $product_items = $order->get_items();
            $user_id = $order->get_user_id();
            if ( !$user_id ) {
                return;
            }
            $user = new WP_User($user_id);
            foreach ( $product_items as $product_item ) {
                $role = get_post_meta( $product_item->get_product_id(), '_dfxwcrc_role_assignment', true );
                if ( empty( $role ) || empty( trim( $role ) ) ) {
                    continue;
                }
                $roles_for_product = explode( ',', $role );
                foreach ( $roles_for_product as $role_for_product ) {
                    $role_for_product = trim( $role_for_product );
                    if ( $role_for_product !== 'none' && !empty( $role_for_product ) ) {
                        $this->maybe_remove_role_from_user( $user, $role_for_product, $order );
                    }
                }
            }
        }

        /**
         * @param WP_User $user
         * @param string $new_role
         * @param WC_Order | null $order Order object where the role change is being notified
         * @param string $note
         *
         * @return void
         */
        /**
         * Roles on this user that belong to somebody else, remembered.
         *
         * `replace_roles` used to call set_role(), which wipes every role the
         * user has. That is correct for the role this plugin is replacing, but
         * it also destroyed roles another plugin was actively managing —
         * WooCommerce Subscriptions' subscriber role, Members, MemberPress,
         * anything. The other plugin would put its role back on its next event
         * and this one would wipe it again on the next grant.
         *
         * A role counts as foreign when this plugin never granted it and it was
         * not part of the snapshot taken at the first grant (that snapshot is
         * what replace mode is meant to replace, and it is restored later). The
         * cache exists for a role that is both foreign and managed: seen_now
         * cannot tell it apart, so it is remembered from when it could.
         *
         * Only roles the user holds right now are ever carried over. Every
         * rewrite re-adds the foreign roles, so if one is missing it was the
         * other plugin (or a site admin) who removed it, and that decision
         * stands: it is evicted from the cache rather than restored. Restoring
         * it turned a revoked administrator back into an administrator on the
         * next purchase. The filter cannot add a role the user lacks either —
         * it can narrow the protection, never turn it into a grant.
         *
         * administrator is never cached at all. Replace mode does not touch an
         * administrator in the first place, see maybe_add_role_to_user().
         *
         * Deliberately provider-agnostic — no plugin is named or detected. The
         * filter is there for the case where a site needs to correct the guess.
         *
         * @param WP_User  $user    User being modified.
         * @param string[] $managed Roles this plugin currently manages.
         *
         * @return string[] Roles to carry over.
         */
        private function remember_foreign_roles( $user, array $managed ) {
            $current = (array) $user->roles;
            $old_roles = get_user_meta( $user->ID, 'dfxwcrc_old_roles', true );
            $old_roles = ( is_array( $old_roles ) ? $old_roles : array() );
            $known = get_user_meta( $user->ID, 'dfxwcrc_foreign_roles', true );
            $known = ( is_array( $known ) ? array_intersect( $known, $current ) : array() );
            $seen_now = array_diff( $current, $managed, $old_roles );
            $foreign = array_values( array_unique( array_merge( $known, $seen_now ) ) );
            $foreign = array_values( array_filter( (array) apply_filters(
                'dfx_woo_role_changer_foreign_roles',
                $foreign,
                $user,
                $managed
            ), function ( $role ) use($current) {
                return is_string( $role ) && 'administrator' !== $role && in_array( $role, $current, true ) && array_key_exists( $role, wp_roles()->get_names() );
            } ) );
            if ( $foreign ) {
                update_user_meta( $user->ID, 'dfxwcrc_foreign_roles', $foreign );
            } else {
                delete_user_meta( $user->ID, 'dfxwcrc_foreign_roles' );
            }
            return $foreign;
        }

        /**
         * Drops a foreign role from the cache the moment it leaves the user.
         *
         * remember_foreign_roles() already ignores stale entries when it reads
         * them; this keeps the stored meta itself from ever holding a role the
         * user no longer has. Runs after any remove_role() or set_role(), by
         * whoever calls it, except our own rewrite in replace mode, which
         * removes the foreign roles only to put them straight back.
         *
         * @param int $user_id User whose roles changed.
         *
         * @return void
         */
        public function forget_revoked_foreign_roles( $user_id ) {
            if ( $this->rewriting_roles ) {
                return;
            }
            $known = get_user_meta( $user_id, 'dfxwcrc_foreign_roles', true );
            if ( !is_array( $known ) || !$known ) {
                return;
            }
            $user = new WP_User($user_id);
            $still = array_values( array_intersect( $known, (array) $user->roles ) );
            if ( $still === array_values( $known ) ) {
                return;
            }
            if ( $still ) {
                update_user_meta( $user_id, 'dfxwcrc_foreign_roles', $still );
            } else {
                delete_user_meta( $user_id, 'dfxwcrc_foreign_roles' );
            }
        }

        public function maybe_add_role_to_user(
            $user,
            $new_role,
            $order = null,
            $note = ''
        ) {
            $new_role = apply_filters(
                'dfx_woo_role_changer_maybe_add_role_to_user',
                $new_role,
                $user,
                $order
            );
            $role_was_added = false;
            if ( $this->get_current_mode() === 'replace_roles' ) {
                // Never replace the administrator role.
                if ( in_array( 'administrator', $user->roles, true ) ) {
                    return;
                }
                $managed = get_user_meta( $user->ID, 'dfxwcrc_managed_roles', true );
                $managed = ( is_array( $managed ) ? $managed : array() );
                if ( !in_array( $new_role, $managed, true ) ) {
                    if ( empty( $managed ) && !metadata_exists( 'user', $user->ID, 'dfxwcrc_old_roles' ) ) {
                        // First managed grant: preserve the user's original roles.
                        // These are the ones replace mode legitimately replaces,
                        // and they come back when the last managed role goes.
                        update_user_meta( $user->ID, 'dfxwcrc_old_roles', $user->roles );
                    }
                    $managed[] = $new_role;
                    update_user_meta( $user->ID, 'dfxwcrc_managed_roles', $managed );
                    // In replace_roles mode the user holds exactly one *managed*
                    // role at a time; the most-recently granted one wins. Roles
                    // another plugin put there are carried over, see
                    // remember_foreign_roles().
                    $foreign = $this->remember_foreign_roles( $user, $managed );
                    $this->rewriting_roles = true;
                    try {
                        $user->set_role( $new_role );
                        foreach ( $foreign as $foreign_role ) {
                            $user->add_role( $foreign_role );
                        }
                    } finally {
                        $this->rewriting_roles = false;
                    }
                    $role_was_added = true;
                }
            } else {
                if ( !in_array( $new_role, $user->roles, true ) ) {
                    $user->add_role( $new_role );
                    $role_was_added = true;
                }
            }
            if ( $role_was_added && $order ) {
                if ( !empty( $note ) ) {
                    $note .= ' ';
                }
                $note .= sprintf( 
                    /* translators: 1: role name, 2: user login */
                    __( 'Added role "%1$s" to user "%2$s"', 'dfx-woo-role-changer' ),
                    esc_html( self::role_label( $new_role ) ),
                    $user->user_login
                 );
                $order->add_order_note( $note );
            }
            do_action(
                'dfx_woo_role_changer_role_maybe_assigned',
                $user,
                $new_role,
                ( $order ? $order->get_id() : 0 )
            );
        }

        /**
         * @param WP_User $user
         * @param string $new_role
         * @param WC_Order | null $order Order object where the role change is being notified
         * @param string $note
         *
         * @return void
         */
        public function maybe_remove_role_from_user(
            $user,
            $role,
            $order = null,
            $note = ''
        ) {
            $role_was_removed = false;
            if ( $this->get_current_mode() === 'replace_roles' ) {
                $managed = get_user_meta( $user->ID, 'dfxwcrc_managed_roles', true );
                $managed = ( is_array( $managed ) ? $managed : array() );
                if ( in_array( $role, $managed, true ) ) {
                    $managed = array_values( array_diff( $managed, array($role) ) );
                    $role_was_removed = true;
                    // Capture anything a third party added before we rewrite the
                    // role set, or it would be lost here too.
                    $foreign = $this->remember_foreign_roles( $user, array_merge( $managed, array($role) ) );
                    // Never cached as foreign, so set_role() below would strip it.
                    // Kept only because the user holds it at this very moment.
                    $is_administrator = in_array( 'administrator', $user->roles, true );
                    $this->rewriting_roles = true;
                    try {
                        if ( empty( $managed ) ) {
                            // No managed roles remain; restore the user's original roles.
                            $old_roles = get_user_meta( $user->ID, 'dfxwcrc_old_roles', true );
                            $user->set_role( '' );
                            if ( is_array( $old_roles ) ) {
                                foreach ( $old_roles as $old_role ) {
                                    $user->add_role( $old_role );
                                }
                            }
                            delete_user_meta( $user->ID, 'dfxwcrc_old_roles' );
                            delete_user_meta( $user->ID, 'dfxwcrc_managed_roles' );
                            delete_user_meta( $user->ID, 'dfxwcrc_foreign_roles' );
                        } else {
                            // Other managed roles still active; fall back to the most recent.
                            update_user_meta( $user->ID, 'dfxwcrc_managed_roles', $managed );
                            $user->set_role( end( $managed ) );
                        }
                        foreach ( $foreign as $foreign_role ) {
                            $user->add_role( $foreign_role );
                        }
                        if ( $is_administrator ) {
                            $user->add_role( 'administrator' );
                        }
                    } finally {
                        $this->rewriting_roles = false;
                    }
                }
            } else {
                if ( in_array( $role, $user->roles, true ) ) {
                    $user->remove_role( $role );
                    $role_was_removed = true;
                }
            }
            if ( $role_was_removed && $order ) {
                if ( !empty( $note ) ) {
                    $note .= ' ';
                }
                $note .= sprintf( 
                    /* translators: 1: role name, 2: user login */
                    __( 'Removed role "%1$s" from user "%2$s".', 'dfx-woo-role-changer' ),
                    esc_html( self::role_label( $role ) ),
                    $user->user_login
                 );
                $order->add_order_note( $note );
            }
        }

        public function add_settings_link( $links ) {
            $settings_link = '<a href="admin.php?page=wc-settings&tab=products#dfx_woo_role_changer_settings">' . __( 'Settings', 'dfx-woo-role-changer' ) . '</a>';
            array_unshift( $links, $settings_link );
            return $links;
        }

        public function render_settings_tab() {
            // Show only if the current section is the general default section
            if ( isset( $_GET['section'] ) && $_GET['section'] !== '' ) {
                return;
            }
            echo '<a id="dfx_woo_role_changer_settings"></a>';
            woocommerce_admin_fields( $this->get_settings() );
        }

        /**
         * Our settings live in WooCommerce → Settings → Products, so the author's
         * other plugins get a section there, beside General and Inventory.
         */
        public function add_more_plugins_section( $sections ) {
            // Plain text; WC_Settings_Page::output_sections() escapes it.
            $sections[self::MORE_PLUGINS_SECTION] = dfx_plugin_showcase_label();
            return $sections;
        }

        public function render_more_plugins_section() {
            global $current_section;
            if ( self::MORE_PLUGINS_SECTION !== $current_section ) {
                return;
            }
            // Nothing to save here.
            $GLOBALS['hide_save_button'] = true;
            dfx_plugin_showcase_render( array(
                'exclude' => 'role-changer',
            ) );
        }

        public function update_settings() {
            woocommerce_update_options( $this->get_settings() );
        }

        private function get_current_mode() {
            $mode = get_option( 'dfx_woo_role_changer_mode_selection', 'add_remove_roles' );
            return $mode;
        }

        private function get_current_grant_moment() {
            $mode = get_option( 'dfx_woo_role_changer_grant_moment', ['on_payment'] );
            return $mode;
        }

        private function get_settings() {
            $settings = [];
            $settings['dfx_woo_role_changer_title'] = [
                'name' => __( 'DFX Role Changer Settings', 'dfx-woo-role-changer' ),
                'type' => 'title',
                'desc' => '',
                'id'   => 'dfx_woo_role_changer_settings',
            ];
            $settings['dfx_woo_role_changer_section_start'] = [
                'type' => 'sectionstart',
                'id'   => 'dfx_woo_role_changer_section_start',
            ];
            $settings['dfx_woo_role_changer_mode_selection'] = [
                'name'    => __( 'Role assignment mode', 'dfx-woo-role-changer' ),
                'type'    => 'select',
                'default' => 'add_remove_roles',
                'options' => [
                    'add_remove_roles' => __( 'Add/Remove Roles', 'dfx-woo-role-changer' ),
                    'replace_roles'    => __( 'Replace Roles', 'dfx-woo-role-changer' ),
                ],
                'desc'    => __( 'Choose the mode of role assignment. If you are using a plugin that allows managing multiple roles for a given user, you can choose to add or remove roles. If not, you should choose to replace the role.', 'dfx-woo-role-changer' ),
                'id'      => 'dfx_woo_role_changer_mode_selection',
            ];
            $settings['dfx_woo_role_changer_grant_moment'] = [
                'name'    => __( 'When to grant roles', 'dfx-woo-role-changer' ),
                'type'    => 'multiselect',
                'default' => ['on_payment'],
                'options' => [
                    'on_payment'    => __( 'On order payment', 'dfx-woo-role-changer' ),
                    'on_processing' => __( 'When order gets to Processing state', 'dfx-woo-role-changer' ),
                    'on_completed'  => __( 'When order gets to Completed state', 'dfx-woo-role-changer' ),
                ],
                'class'   => 'wc-enhanced-select',
                'desc'    => __( 'When in the order lifecycle the role should be granted. If you choose more than one option, the role will be granted at all the selected moments.', 'dfx-woo-role-changer' ),
                'id'      => 'dfx_woo_role_changer_grant_moment',
            ];
            // Message for non-premium users.
            //
            // Gated on is_not_paying() and NOT on can_use_premium_code__premium_only():
            // this block has to survive into the free build, which is the only place
            // it is ever shown. Several of the features listed below live in files
            // marked @fs_premium_only, so they leave no trace in the free build at all
            // — without this list a free user has no way to learn they exist.
            if ( dfx_woo_role_changer_fs()->is_not_paying() ) {
                $premium_features = [
                    __( 'Restrict your store by role: hide products and categories from the catalog and search, deny direct URL access, block add-to-cart, and set prices, payment gateways and shipping methods per role.', 'dfx-woo-role-changer' ),
                    __( 'Retroactive sync: align the roles of members who already existed before you configured the mapping, in batches and safe to re-run.', 'dfx-woo-role-changer' ),
                    __( 'Unlimited MemberPress levels, several roles per membership, and a mapping for every membership state.', 'dfx-woo-role-changer' ),
                    __( 'Roles tied to subscription products, a role expiry period per product, roles per variation and several roles per product.', 'dfx-woo-role-changer' )
                ];
                $list = '';
                foreach ( $premium_features as $feature ) {
                    $list .= '<li>' . esc_html( $feature ) . '</li>';
                }
                $settings['dfx_woo_role_changer_premium_message'] = [
                    'name'     => __( 'Unlock Premium Features', 'dfx-woo-role-changer' ),
                    'type'     => 'title',
                    'desc_tip' => false,
                    'desc'     => '<ul style="list-style:disc;margin-left:1.5em">' . $list . '</ul>' . sprintf( 
                        /* translators: %s: checkout URL */
                        __( '<a href="%s"><small>Unlock Premium Features</small></a>', 'dfx-woo-role-changer' ),
                        esc_url( dfx_woo_role_changer_fs()->checkout_url() )
                     ),
                    'id'       => 'dfx_woo_role_changer_premium_message',
                ];
            }
            $settings['dfx_woo_role_changer_section_end'] = array(
                'type' => 'sectionend',
                'id'   => 'dfx_woo_role_changer_section_end',
            );
            return apply_filters( 'dfx_woo_role_changer_settings', $settings );
        }

    }

    /**
     * Gets the instance of the `DfxFeedbackPlugin` class.  This function is useful for quickly grabbing data
     * used throughout the plugin.
     *
     * @return object
     * @since  1.0.0
     */
    function dfx_woo_role_changer_plugin() {
        return DfxWooRoleChanger::get_instance();
    }

    // Let's roll!
    dfx_woo_role_changer_plugin();
}