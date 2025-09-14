<?php
/**
 * Plugin Name: ACF Shortcodes Activator
 * Plugin URI: https://github.com/votre-nom/acf-shortcodes-activator
 * Description: Active les shortcodes pour les champs ACF (Advanced Custom Fields)
 * Version: 1.0.0
 * Author: Cédric GIRARD
 * Author URI: https://www.effi10.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: acf-shortcodes
 * Domain Path: /languages
 */

// Empêcher l'accès direct au fichier
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Classe principale du plugin
 */
class ACF_Shortcodes_Activator {
    
    /**
     * Instance unique du plugin
     */
    private static $instance = null;
    
    /**
     * Version du plugin
     */
    const VERSION = '1.0.0';
    
    /**
     * Constructeur privé pour le pattern Singleton
     */
    private function __construct() {
        $this->init_hooks();
    }
    
    /**
     * Récupère l'instance unique du plugin
     */
    public static function get_instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Initialise les hooks WordPress
     */
    private function init_hooks() {
        // Hook d'activation du plugin
        register_activation_hook( __FILE__, array( $this, 'activate' ) );
        
        // Hook de désactivation du plugin
        register_deactivation_hook( __FILE__, array( $this, 'deactivate' ) );
        
        // Initialisation du plugin
        add_action( 'plugins_loaded', array( $this, 'init' ) );
        
        // Activation des shortcodes ACF
        add_action( 'acf/init', array( $this, 'enable_acf_shortcodes' ) );
        
        // Ajout d'un lien dans la liste des plugins
        add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), array( $this, 'add_action_links' ) );
    }
    
    /**
     * Initialise le plugin
     */
    public function init() {
        // Chargement des traductions
        load_plugin_textdomain( 'acf-shortcodes', false, dirname( plugin_basename( __FILE__ ) ) . '/languages' );
        
        // Vérification si ACF est installé et actif
        if ( ! $this->is_acf_active() ) {
            add_action( 'admin_notices', array( $this, 'acf_not_active_notice' ) );
        }
    }
    
    /**
     * Active les shortcodes pour ACF
     */
    public function enable_acf_shortcodes() {
        // Vérification de sécurité : s'assurer qu'ACF est disponible
        if ( function_exists( 'acf_update_setting' ) ) {
            acf_update_setting( 'enable_shortcode', true );
        }
    }
    
    /**
     * Vérifie si ACF est installé et actif
     */
    private function is_acf_active() {
        return class_exists( 'ACF' ) || function_exists( 'acf' );
    }
    
    /**
     * Affiche un avertissement si ACF n'est pas actif
     */
    public function acf_not_active_notice() {
        ?>
        <div class="notice notice-warning is-dismissible">
            <p>
                <strong><?php _e( 'ACF Shortcodes Activator', 'acf-shortcodes' ); ?></strong>: 
                <?php _e( 'Ce plugin nécessite l\'extension Advanced Custom Fields (ACF) pour fonctionner.', 'acf-shortcodes' ); ?>
            </p>
        </div>
        <?php
    }
    
    /**
     * Actions lors de l'activation du plugin
     */
    public function activate() {
        // Rien de spécial à faire pour ce plugin simple
        // Mais on pourrait ajouter des options par défaut si nécessaire
    }
    
    /**
     * Actions lors de la désactivation du plugin
     */
    public function deactivate() {
        // Les shortcodes ACF seront automatiquement désactivés
        // quand le plugin sera désactivé
    }
    
    /**
     * Ajoute des liens d'action dans la liste des plugins
     */
    public function add_action_links( $links ) {
        $custom_links = array(
            '<span style="color: #46b450; font-weight: bold;">' . __( 'Actif', 'acf-shortcodes' ) . '</span>',
        );
        
        return array_merge( $custom_links, $links );
    }
}

// Initialisation du plugin
ACF_Shortcodes_Activator::get_instance();