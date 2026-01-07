<?php
/**
 * Plugin Name: WhatsApp Chat Plugin
 * Plugin URI: https://yourwebsite.com
 * Description: Add a floating WhatsApp chat button to your website for easy customer communication.
 * Version: 1.0.0
 * Author: Your Name
 * License: GPL v2 or later
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('WHATSAPP_CHAT_PLUGIN_URL', plugin_dir_url(__FILE__));
define('WHATSAPP_CHAT_PLUGIN_PATH', plugin_dir_path(__FILE__));

class WhatsAppChatPlugin {

    public function __construct() {
        add_action('init', array($this, 'init'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
        add_action('wp_footer', array($this, 'render_chat_button'));
        add_action('admin_menu', array($this, 'admin_menu'));
        add_action('admin_init', array($this, 'admin_init'));
        add_action('admin_enqueue_scripts', array($this, 'admin_enqueue_scripts'));
        add_action('wp_ajax_save_whatsapp_chat_settings', array($this, 'handle_ajax_save'));
        register_activation_hook(__FILE__, array($this, 'activate'));
    }

    public function init() {
        // Plugin initialization
    }

    public function activate() {
        // Set default options - Basic Settings
        add_option('whatsapp_chat_number', '');
        add_option('whatsapp_chat_message', 'Hello! I need help.');
        add_option('whatsapp_chat_position', 'bottom-right');
        add_option('whatsapp_chat_enabled', '1');
        add_option('whatsapp_chat_button_text', 'Chat with us');
        add_option('whatsapp_chat_offline_message', 'We are offline now. Leave a message.');
        add_option('whatsapp_chat_admin_name', 'Support Team');
        add_option('whatsapp_chat_admin_avatar', '');

        // Appearance Settings
        add_option('whatsapp_chat_header_color', '#25D366');
        add_option('whatsapp_chat_button_color', '#25D366');
        add_option('whatsapp_chat_button_size', 'medium');
        add_option('whatsapp_chat_corner_radius', '12');
        add_option('whatsapp_chat_shadow_intensity', 'medium');
        add_option('whatsapp_chat_animation_style', 'pulse');

        // Chat Window Settings
        add_option('whatsapp_chat_window_theme', 'default');
        add_option('whatsapp_chat_greeting_message', 'Hi! How can I help you today?');
        add_option('whatsapp_chat_show_timestamp', '1');
        add_option('whatsapp_chat_window_width', '350');

        // Advanced Settings
        add_option('whatsapp_chat_show_on_mobile', '1');
        add_option('whatsapp_chat_show_on_desktop', '1');
        add_option('whatsapp_chat_delay_seconds', '0');
        add_option('whatsapp_chat_hide_on_pages', '');
        add_option('whatsapp_chat_custom_css', '');
    }

    public function enqueue_scripts() {
        wp_enqueue_style('whatsapp-chat-style', WHATSAPP_CHAT_PLUGIN_URL . 'assets/style.css', array(), '1.0.0');
        wp_enqueue_script('whatsapp-chat-script', WHATSAPP_CHAT_PLUGIN_URL . 'assets/script.js', array('jquery'), '1.0.0', true);

        // Pass data to JavaScript
        wp_localize_script('whatsapp-chat-script', 'whatsapp_chat', array(
            'number' => get_option('whatsapp_chat_number', ''),
            'message' => get_option('whatsapp_chat_message', 'Hello! I need help.'),
            'position' => get_option('whatsapp_chat_position', 'bottom-right'),
            'enabled' => get_option('whatsapp_chat_enabled', '1'),
            'button_text' => get_option('whatsapp_chat_button_text', 'Chat with us'),
            'admin_name' => get_option('whatsapp_chat_admin_name', 'Support Team'),
            'admin_avatar' => get_option('whatsapp_chat_admin_avatar', ''),
            'header_color' => get_option('whatsapp_chat_header_color', '#25D366'),
            'button_color' => get_option('whatsapp_chat_button_color', '#25D366'),
            'button_size' => get_option('whatsapp_chat_button_size', 'medium'),
            'corner_radius' => get_option('whatsapp_chat_corner_radius', '12'),
            'greeting_message' => get_option('whatsapp_chat_greeting_message', 'Hi! How can I help you today?'),
            'show_timestamp' => get_option('whatsapp_chat_show_timestamp', '1'),
            'window_width' => get_option('whatsapp_chat_window_width', '350'),
            'show_on_mobile' => get_option('whatsapp_chat_show_on_mobile', '1'),
            'show_on_desktop' => get_option('whatsapp_chat_show_on_desktop', '1'),
            'delay_seconds' => get_option('whatsapp_chat_delay_seconds', '0'),
            'custom_css' => get_option('whatsapp_chat_custom_css', '')
        ));
    }

    public function render_chat_button() {
        if (!get_option('whatsapp_chat_enabled', '1')) {
            return;
        }

        $number = get_option('whatsapp_chat_number', '');
        $message = get_option('whatsapp_chat_message', 'Hello! I need help.');
        $position = get_option('whatsapp_chat_position', 'bottom-right');
        $button_text = get_option('whatsapp_chat_button_text', 'Chat with us');

        if (empty($number)) {
            return;
        }

        // Render chat button
        echo '<div id="whatsapp-chat-button" class="whatsapp-chat-' . esc_attr($position) . '">';
        echo '<div class="whatsapp-chat-tooltip">' . esc_html($button_text) . '</div>';
        echo '<div class="whatsapp-chat-icon">';
        echo '<svg viewBox="0 0 24 24" width="24" height="24">';
        echo '<path fill="currentColor" d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.531 3.488"/>';
        echo '</svg>';
        echo '</div>';
        echo '</div>';
    }

    public function admin_menu() {
        add_menu_page(
            'WhatsApp Chat Settings',           // Page title
            'WhatsApp Chat',                    // Menu title
            'manage_options',                   // Capability
            'whatsapp-chat-settings',           // Menu slug
            array($this, 'admin_page'),         // Function
            'dashicons-whatsapp',               // Icon (you can use a custom SVG or dashicon)
            30                                  // Position
        );

        // Add submenu items
        add_submenu_page(
            'whatsapp-chat-settings',
            'Basic Settings',
            'Basic Settings',
            'manage_options',
            'whatsapp-chat-settings',
            array($this, 'admin_page')
        );

        add_submenu_page(
            'whatsapp-chat-settings',
            'Appearance',
            'Appearance',
            'manage_options',
            'whatsapp-chat-appearance',
            array($this, 'admin_page')
        );

        add_submenu_page(
            'whatsapp-chat-settings',
            'Chat Window',
            'Chat Window',
            'manage_options',
            'whatsapp-chat-window',
            array($this, 'admin_page')
        );

        add_submenu_page(
            'whatsapp-chat-settings',
            'Advanced',
            'Advanced',
            'manage_options',
            'whatsapp-chat-advanced',
            array($this, 'admin_page')
        );
    }

    public function admin_init() {
        // Register settings groups for different tabs
        $basic_settings = array(
            'whatsapp_chat_number', 'whatsapp_chat_message', 'whatsapp_chat_position',
            'whatsapp_chat_enabled', 'whatsapp_chat_button_text', 'whatsapp_chat_admin_name',
            'whatsapp_chat_admin_avatar'
        );

        $appearance_settings = array(
            'whatsapp_chat_header_color', 'whatsapp_chat_button_color', 'whatsapp_chat_button_size',
            'whatsapp_chat_corner_radius', 'whatsapp_chat_shadow_intensity', 'whatsapp_chat_animation_style'
        );

        $window_settings = array(
            'whatsapp_chat_window_theme', 'whatsapp_chat_greeting_message',
            'whatsapp_chat_show_timestamp', 'whatsapp_chat_window_width'
        );

        $advanced_settings = array(
            'whatsapp_chat_show_on_mobile', 'whatsapp_chat_show_on_desktop',
            'whatsapp_chat_delay_seconds', 'whatsapp_chat_hide_on_pages', 'whatsapp_chat_custom_css'
        );

        // Register settings with separate groups for each tab
        foreach ($basic_settings as $setting) {
            register_setting('whatsapp_chat_basic_settings', $setting, array(
                'sanitize_callback' => array($this, 'sanitize_setting')
            ));
        }

        foreach ($appearance_settings as $setting) {
            register_setting('whatsapp_chat_appearance_settings', $setting, array(
                'sanitize_callback' => array($this, 'sanitize_setting')
            ));
        }

        foreach ($window_settings as $setting) {
            register_setting('whatsapp_chat_window_settings', $setting, array(
                'sanitize_callback' => array($this, 'sanitize_setting')
            ));
        }

        foreach ($advanced_settings as $setting) {
            register_setting('whatsapp_chat_advanced_settings', $setting, array(
                'sanitize_callback' => array($this, 'sanitize_setting')
            ));
        }
    }

    public function sanitize_setting($value) {
        // Advanced sanitization based on setting type
        if (is_array($value)) {
            return array_map('sanitize_text_field', $value);
        }

        // Handle specific field types
        if (strpos(current_filter(), 'whatsapp_chat_number') !== false) {
            // Validate phone number format
            $value = preg_replace('/[^0-9+\-\s\(\)]/', '', $value);
        } elseif (strpos(current_filter(), 'color') !== false) {
            // Validate hex color
            if (!preg_match('/^#[a-f0-9]{6}$/i', $value)) {
                $value = '#25D366'; // Default color
            }
        } elseif (strpos(current_filter(), 'delay_seconds') !== false) {
            // Validate delay range
            $value = max(0, min(60, intval($value)));
        } elseif (strpos(current_filter(), 'window_width') !== false) {
            // Validate window width range
            $value = max(300, min(500, intval($value)));
        } elseif (strpos(current_filter(), 'corner_radius') !== false) {
            // Validate corner radius range
            $value = max(0, min(25, intval($value)));
        }

        return sanitize_text_field($value);
    }

    public function handle_ajax_save() {
        check_ajax_referer('whatsapp_chat_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_die('Unauthorized access');
        }

        // Get the current tab from the request
        $tab = isset($_POST['tab']) ? sanitize_text_field($_POST['tab']) : 'basic';

        // Define settings groups for each tab
        $tab_settings = array(
            'basic' => array(
                'whatsapp_chat_number', 'whatsapp_chat_message', 'whatsapp_chat_position',
                'whatsapp_chat_enabled', 'whatsapp_chat_button_text', 'whatsapp_chat_admin_name',
                'whatsapp_chat_admin_avatar'
            ),
            'appearance' => array(
                'whatsapp_chat_header_color', 'whatsapp_chat_button_color', 'whatsapp_chat_button_size',
                'whatsapp_chat_corner_radius', 'whatsapp_chat_shadow_intensity', 'whatsapp_chat_animation_style'
            ),
            'window' => array(
                'whatsapp_chat_window_theme', 'whatsapp_chat_greeting_message',
                'whatsapp_chat_show_timestamp', 'whatsapp_chat_window_width'
            ),
            'advanced' => array(
                'whatsapp_chat_show_on_mobile', 'whatsapp_chat_show_on_desktop',
                'whatsapp_chat_delay_seconds', 'whatsapp_chat_hide_on_pages', 'whatsapp_chat_custom_css'
            )
        );

        $settings = array();
        $allowed_settings = isset($tab_settings[$tab]) ? $tab_settings[$tab] : $tab_settings['basic'];

        // Only process settings for the current tab
        foreach ($allowed_settings as $setting) {
            if (isset($_POST[$setting])) {
                $value = $this->sanitize_setting($_POST[$setting]);
                update_option($setting, $value);
                $settings[$setting] = $value;
            }
        }

        wp_send_json_success(array(
            'message' => 'Settings saved successfully!',
            'tab' => $tab,
            'settings' => $settings
        ));
    }

    public function admin_enqueue_scripts($hook) {
        // Only load on our settings pages
        if (strpos($hook, 'whatsapp-chat') === false) {
            return;
        }

        // Enqueue WordPress media uploader
        wp_enqueue_media();
        wp_enqueue_script('jquery');
        wp_enqueue_script(
            'whatsapp-chat-admin-script',
            WHATSAPP_CHAT_PLUGIN_URL . 'assets/admin-script.js',
            array('jquery', 'media-upload'),
            '1.0.0',
            true
        );

        // Pass AJAX URL and nonce to JavaScript
        wp_localize_script('whatsapp-chat-admin-script', 'whatsapp_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('whatsapp_chat_nonce')
        ));
    }

    public function admin_page() {
        // Determine active tab based on page parameter
        $page = isset($_GET['page']) ? $_GET['page'] : 'whatsapp-chat-settings';
        $active_tab = 'basic';

        switch($page) {
            case 'whatsapp-chat-appearance':
                $active_tab = 'appearance';
                break;
            case 'whatsapp-chat-window':
                $active_tab = 'window';
                break;
            case 'whatsapp-chat-advanced':
                $active_tab = 'advanced';
                break;
            default:
                $active_tab = 'basic';
        }

        // Allow tab parameter to override page-based detection
        if (isset($_GET['tab'])) {
            $active_tab = $_GET['tab'];
        }

        ?>
        <div class="wrap whatsapp-admin-wrap">
            <div class="whatsapp-admin-header">
                <h1><span class="whatsapp-icon">💬</span> WhatsApp Chat Settings</h1>
                <p class="whatsapp-subtitle">Configure your WhatsApp chat button and customize the user experience</p>
            </div>

            <div class="whatsapp-admin-content">
                <nav class="nav-tab-wrapper whatsapp-nav-tabs">
                    <a href="?page=whatsapp-chat-settings" class="nav-tab <?php echo $active_tab == 'basic' ? 'nav-tab-active' : ''; ?>">
                        <span class="dashicons dashicons-admin-generic"></span>
                        Basic Settings
                    </a>
                    <a href="?page=whatsapp-chat-appearance" class="nav-tab <?php echo $active_tab == 'appearance' ? 'nav-tab-active' : ''; ?>">
                        <span class="dashicons dashicons-art"></span>
                        Appearance
                    </a>
                    <a href="?page=whatsapp-chat-window" class="nav-tab <?php echo $active_tab == 'window' ? 'nav-tab-active' : ''; ?>">
                        <span class="dashicons dashicons-format-chat"></span>
                        Chat Window
                    </a>
                    <a href="?page=whatsapp-chat-advanced" class="nav-tab <?php echo $active_tab == 'advanced' ? 'nav-tab-active' : ''; ?>">
                        <span class="dashicons dashicons-admin-settings"></span>
                        Advanced
                    </a>
                </nav>

                <div class="whatsapp-settings-container">
                    <div class="whatsapp-settings-main">
                        <form method="post" action="options.php" id="whatsapp-settings-form">
                            <input type="hidden" name="current_tab" value="<?php echo esc_attr($active_tab); ?>" />
                            <?php
                            // Set the correct settings group based on active tab
                            switch($active_tab) {
                                case 'appearance':
                                    settings_fields('whatsapp_chat_appearance_settings');
                                    break;
                                case 'window':
                                    settings_fields('whatsapp_chat_window_settings');
                                    break;
                                case 'advanced':
                                    settings_fields('whatsapp_chat_advanced_settings');
                                    break;
                                default:
                                    settings_fields('whatsapp_chat_basic_settings');
                            }
                            ?>

                <?php if ($active_tab == 'basic') : ?>
                    <h2>Basic Settings</h2>
                    <table class="form-table">
                        <tr>
                            <th scope="row">Enable WhatsApp Chat</th>
                            <td>
                                <label>
                                    <input type="checkbox" name="whatsapp_chat_enabled" value="1" <?php checked(get_option('whatsapp_chat_enabled', '1'), '1'); ?> />
                                    Enable the WhatsApp chat button
                                </label>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">WhatsApp Number</th>
                            <td>
                                <input type="text" name="whatsapp_chat_number" value="<?php echo esc_attr(get_option('whatsapp_chat_number', '')); ?>" class="regular-text" placeholder="+1234567890" />
                                <p class="description">Enter your WhatsApp number with country code (e.g., +1234567890)</p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">Default Message</th>
                            <td>
                                <textarea name="whatsapp_chat_message" rows="3" class="large-text"><?php echo esc_textarea(get_option('whatsapp_chat_message', 'Hello! I need help.')); ?></textarea>
                                <p class="description">Default message that will be pre-filled in WhatsApp</p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">Button Position</th>
                            <td>
                                <select name="whatsapp_chat_position">
                                    <option value="bottom-right" <?php selected(get_option('whatsapp_chat_position', 'bottom-right'), 'bottom-right'); ?>>Bottom Right</option>
                                    <option value="bottom-left" <?php selected(get_option('whatsapp_chat_position', 'bottom-right'), 'bottom-left'); ?>>Bottom Left</option>
                                    <option value="top-right" <?php selected(get_option('whatsapp_chat_position', 'bottom-right'), 'top-right'); ?>>Top Right</option>
                                    <option value="top-left" <?php selected(get_option('whatsapp_chat_position', 'bottom-right'), 'top-left'); ?>>Top Left</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">Button Text</th>
                            <td>
                                <input type="text" name="whatsapp_chat_button_text" value="<?php echo esc_attr(get_option('whatsapp_chat_button_text', 'Chat with us')); ?>" class="regular-text" />
                                <p class="description">Text shown in the tooltip when hovering over the button</p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">Admin Name</th>
                            <td>
                                <input type="text" name="whatsapp_chat_admin_name" value="<?php echo esc_attr(get_option('whatsapp_chat_admin_name', 'Support Team')); ?>" class="regular-text" />
                                <p class="description">Name displayed in the chat window</p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">Admin Avatar</th>
                            <td>
                                <div class="whatsapp-avatar-upload">
                                    <input type="hidden" name="whatsapp_chat_admin_avatar" id="whatsapp_chat_admin_avatar" value="<?php echo esc_attr(get_option('whatsapp_chat_admin_avatar', '')); ?>" />
                                    <div class="avatar-preview">
                                        <?php
                                        $avatar_url = get_option('whatsapp_chat_admin_avatar', '');
                                        if ($avatar_url): ?>
                                            <img src="<?php echo esc_url($avatar_url); ?>" alt="Admin Avatar" style="max-width: 80px; height: auto; border-radius: 50%; margin-bottom: 10px;" />
                                        <?php else: ?>
                                            <div style="width: 80px; height: 80px; background: #f0f0f0; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-bottom: 10px; color: #666;">
                                                No Avatar
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <button type="button" class="button upload-avatar-button">Upload Avatar</button>
                                    <?php if ($avatar_url): ?>
                                        <button type="button" class="button remove-avatar-button">Remove Avatar</button>
                                    <?php endif; ?>
                                </div>
                                <p class="description">Upload an avatar image for the admin (recommended size: 80x80px)</p>
                            </td>
                        </tr>
                    </table>

                <?php elseif ($active_tab == 'appearance') : ?>
                    <h2>Appearance Settings</h2>
                    <table class="form-table">
                        <tr>
                            <th scope="row">Header Color</th>
                            <td>
                                <input type="color" name="whatsapp_chat_header_color" value="<?php echo esc_attr(get_option('whatsapp_chat_header_color', '#25D366')); ?>" />
                                <p class="description">Color for the chat window header</p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">Button Color</th>
                            <td>
                                <input type="color" name="whatsapp_chat_button_color" value="<?php echo esc_attr(get_option('whatsapp_chat_button_color', '#25D366')); ?>" />
                                <p class="description">Color for the floating chat button</p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">Button Size</th>
                            <td>
                                <select name="whatsapp_chat_button_size">
                                    <option value="small" <?php selected(get_option('whatsapp_chat_button_size', 'medium'), 'small'); ?>>Small (50px)</option>
                                    <option value="medium" <?php selected(get_option('whatsapp_chat_button_size', 'medium'), 'medium'); ?>>Medium (60px)</option>
                                    <option value="large" <?php selected(get_option('whatsapp_chat_button_size', 'medium'), 'large'); ?>>Large (70px)</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">Corner Radius</th>
                            <td>
                                <input type="range" name="whatsapp_chat_corner_radius" min="0" max="25" value="<?php echo esc_attr(get_option('whatsapp_chat_corner_radius', '12')); ?>" oninput="this.nextElementSibling.value = this.value + 'px'" />
                                <output><?php echo esc_attr(get_option('whatsapp_chat_corner_radius', '12')); ?>px</output>
                                <p class="description">Border radius for the chat window</p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">Shadow Intensity</th>
                            <td>
                                <select name="whatsapp_chat_shadow_intensity">
                                    <option value="none" <?php selected(get_option('whatsapp_chat_shadow_intensity', 'medium'), 'none'); ?>>None</option>
                                    <option value="light" <?php selected(get_option('whatsapp_chat_shadow_intensity', 'medium'), 'light'); ?>>Light</option>
                                    <option value="medium" <?php selected(get_option('whatsapp_chat_shadow_intensity', 'medium'), 'medium'); ?>>Medium</option>
                                    <option value="strong" <?php selected(get_option('whatsapp_chat_shadow_intensity', 'medium'), 'strong'); ?>>Strong</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">Animation Style</th>
                            <td>
                                <select name="whatsapp_chat_animation_style">
                                    <option value="none" <?php selected(get_option('whatsapp_chat_animation_style', 'pulse'), 'none'); ?>>None</option>
                                    <option value="pulse" <?php selected(get_option('whatsapp_chat_animation_style', 'pulse'), 'pulse'); ?>>Pulse</option>
                                    <option value="bounce" <?php selected(get_option('whatsapp_chat_animation_style', 'pulse'), 'bounce'); ?>>Bounce</option>
                                    <option value="shake" <?php selected(get_option('whatsapp_chat_animation_style', 'pulse'), 'shake'); ?>>Shake</option>
                                </select>
                            </td>
                        </tr>
                    </table>

                <?php elseif ($active_tab == 'window') : ?>
                    <h2>Chat Window Settings</h2>
                    <table class="form-table">
                        <tr>
                            <th scope="row">Window Theme</th>
                            <td>
                                <select name="whatsapp_chat_window_theme">
                                    <option value="default" <?php selected(get_option('whatsapp_chat_window_theme', 'default'), 'default'); ?>>Default</option>
                                    <option value="dark" <?php selected(get_option('whatsapp_chat_window_theme', 'default'), 'dark'); ?>>Dark</option>
                                    <option value="light" <?php selected(get_option('whatsapp_chat_window_theme', 'default'), 'light'); ?>>Light</option>
                                </select>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">Greeting Message</th>
                            <td>
                                <textarea name="whatsapp_chat_greeting_message" rows="3" class="large-text"><?php echo esc_textarea(get_option('whatsapp_chat_greeting_message', 'Hi! How can I help you today?')); ?></textarea>
                                <p class="description">Message shown in the chat window</p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">Show Timestamp</th>
                            <td>
                                <label>
                                    <input type="checkbox" name="whatsapp_chat_show_timestamp" value="1" <?php checked(get_option('whatsapp_chat_show_timestamp', '1'), '1'); ?> />
                                    Show timestamp on messages
                                </label>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">Window Width</th>
                            <td>
                                <input type="number" name="whatsapp_chat_window_width" value="<?php echo esc_attr(get_option('whatsapp_chat_window_width', '350')); ?>" min="300" max="500" />px
                                <p class="description">Width of the chat window (300-500px)</p>
                            </td>
                        </tr>
                    </table>

                <?php elseif ($active_tab == 'advanced') : ?>
                    <h2>Advanced Settings</h2>
                    <table class="form-table">
                        <tr>
                            <th scope="row">Device Visibility</th>
                            <td>
                                <label>
                                    <input type="checkbox" name="whatsapp_chat_show_on_mobile" value="1" <?php checked(get_option('whatsapp_chat_show_on_mobile', '1'), '1'); ?> />
                                    Show on mobile devices
                                </label><br><br>
                                <label>
                                    <input type="checkbox" name="whatsapp_chat_show_on_desktop" value="1" <?php checked(get_option('whatsapp_chat_show_on_desktop', '1'), '1'); ?> />
                                    Show on desktop devices
                                </label>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">Delay (seconds)</th>
                            <td>
                                <input type="number" name="whatsapp_chat_delay_seconds" value="<?php echo esc_attr(get_option('whatsapp_chat_delay_seconds', '0')); ?>" min="0" max="60" />
                                <p class="description">Delay before showing the button (0-60 seconds)</p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">Hide on Pages</th>
                            <td>
                                <textarea name="whatsapp_chat_hide_on_pages" rows="3" class="large-text" placeholder="contact, about, privacy-policy"><?php echo esc_textarea(get_option('whatsapp_chat_hide_on_pages', '')); ?></textarea>
                                <p class="description">Page slugs where the button should be hidden (comma-separated)</p>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">Custom CSS</th>
                            <td>
                                <textarea name="whatsapp_chat_custom_css" rows="5" class="large-text" placeholder="/* Custom CSS for WhatsApp Chat */"><?php echo esc_textarea(get_option('whatsapp_chat_custom_css', '')); ?></textarea>
                                <p class="description">Custom CSS to override default styles</p>
                            </td>
                        </tr>
                    </table>
                <?php endif; ?>

                <?php submit_button(); ?>
            </form>

            <div class="whatsapp-chat-preview" style="margin-top: 30px; padding: 20px; border: 1px solid #ddd; background: #f9f9f9;">
                <h3>Live Preview</h3>
                <p>Preview how your WhatsApp chat will look:</p>
                <div style="position: relative; width: 100px; height: 100px;">
                    <div style="width: 60px; height: 60px; background: <?php echo esc_attr(get_option('whatsapp_chat_button_color', '#25D366')); ?>; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; box-shadow: 0 4px 12px rgba(37, 211, 102, 0.4);">
                        <svg viewBox="0 0 24 24" width="28" height="28">
                            <path fill="currentColor" d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.531 3.488"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <style>
            .whatsapp-admin-wrap {
                background: #f1f1f1;
                margin: -20px -20px 0 -22px;
                padding: 0;
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            }

            .whatsapp-admin-header {
                background: linear-gradient(135deg, #25D366, #128C7E);
                color: white;
                padding: 30px 40px;
                margin-bottom: 0;
                box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            }

            .whatsapp-admin-header h1 {
                font-size: 28px;
                font-weight: 600;
                margin: 0;
                display: flex;
                align-items: center;
                gap: 15px;
            }

            .whatsapp-icon {
                font-size: 32px;
            }

            .whatsapp-subtitle {
                margin: 8px 0 0 0;
                font-size: 16px;
                opacity: 0.9;
            }

            .whatsapp-admin-content {
                padding: 0;
            }

            .whatsapp-nav-tabs {
                background: white;
                margin: 0;
                border-bottom: 1px solid #ddd;
                padding: 0 40px;
            }

            .whatsapp-nav-tabs .nav-tab {
                border: none;
                background: none;
                padding: 20px 30px;
                margin: 0;
                border-radius: 0;
                font-size: 14px;
                font-weight: 500;
                color: #666;
                text-decoration: none;
                display: inline-flex;
                align-items: center;
                gap: 8px;
                transition: all 0.3s ease;
                position: relative;
            }

            .whatsapp-nav-tabs .nav-tab:hover {
                color: #25D366;
                background: rgba(37, 211, 102, 0.05);
            }

            .whatsapp-nav-tabs .nav-tab.nav-tab-active {
                color: #25D366;
                background: rgba(37, 211, 102, 0.1);
                border-bottom: 3px solid #25D366;
            }

            .whatsapp-settings-container {
                background: white;
                padding: 40px;
                max-width: 1200px;
            }

            .form-table th {
                font-weight: 600;
                color: #333;
                width: 200px;
                padding: 20px 10px 20px 0;
            }

            .form-table td {
                padding: 20px 10px;
            }

            .form-table tr {
                border-bottom: 1px solid #f0f0f0;
            }

            .whatsapp-chat-preview {
                border-radius: 12px;
                border: 1px solid #e0e0e0;
                background: linear-gradient(135deg, #f8f9fa, #ffffff);
                box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            }

            .whatsapp-chat-preview h3 {
                color: #333;
                font-size: 18px;
                margin: 0 0 10px 0;
            }

            input[type="color"] {
                height: 45px;
                width: 80px;
                padding: 0;
                border: 2px solid #ddd;
                border-radius: 8px;
                cursor: pointer;
                transition: border-color 0.3s ease;
            }

            input[type="color"]:hover {
                border-color: #25D366;
            }

            input[type="range"] {
                width: 250px;
                height: 6px;
                border-radius: 5px;
                background: #ddd;
                outline: none;
                -webkit-appearance: none;
            }

            input[type="range"]::-webkit-slider-thumb {
                -webkit-appearance: none;
                appearance: none;
                width: 20px;
                height: 20px;
                border-radius: 50%;
                background: #25D366;
                cursor: pointer;
            }

            output {
                margin-left: 15px;
                font-weight: 600;
                color: #25D366;
                font-size: 14px;
            }

            .regular-text, .large-text {
                border: 2px solid #e0e0e0;
                border-radius: 6px;
                padding: 12px 15px;
                font-size: 14px;
                transition: border-color 0.3s ease;
            }

            .regular-text:focus, .large-text:focus {
                border-color: #25D366;
                box-shadow: 0 0 0 3px rgba(37, 211, 102, 0.1);
                outline: none;
            }

            select {
                border: 2px solid #e0e0e0;
                border-radius: 6px;
                padding: 12px 15px;
                font-size: 14px;
                min-width: 200px;
                transition: border-color 0.3s ease;
            }

            select:focus {
                border-color: #25D366;
                outline: none;
            }

            .button-primary {
                background: linear-gradient(135deg, #25D366, #128C7E);
                border: none;
                border-radius: 8px;
                padding: 12px 30px;
                font-size: 16px;
                font-weight: 600;
                text-transform: none;
                box-shadow: 0 4px 15px rgba(37, 211, 102, 0.3);
                transition: all 0.3s ease;
            }

            .button-primary:hover {
                background: linear-gradient(135deg, #20b358, #0f7269);
                transform: translateY(-2px);
                box-shadow: 0 6px 20px rgba(37, 211, 102, 0.4);
            }

            .button {
                border-radius: 6px;
                padding: 8px 16px;
                font-size: 14px;
                transition: all 0.3s ease;
            }

            .whatsapp-avatar-upload {
                display: flex;
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }

            .avatar-preview {
                border: 2px dashed #ddd;
                border-radius: 12px;
                padding: 20px;
                text-align: center;
                transition: border-color 0.3s ease;
            }

            .avatar-preview:hover {
                border-color: #25D366;
            }

            .description {
                color: #666;
                font-size: 13px;
                font-style: italic;
                margin-top: 8px;
            }
        </style>
        <?php
    }
}

// Initialize the plugin
new WhatsAppChatPlugin();