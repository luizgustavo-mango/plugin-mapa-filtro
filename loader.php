<?php
if (!defined('ABSPATH'))
  exit;

$modulos = [
  'mapa'
];


foreach ($modulos as $module) {
  $module_path = plugin_dir_path(__FILE__) . "includes/$module/";


  if (file_exists($module_path . 'cpt.php')) {
    require_once $module_path . 'cpt.php';
  }


  if (file_exists($module_path . 'widget.php')) {
    require_once $module_path . 'widget.php';
  }
  if (file_exists($module_path . 'fields.php')) {
    require_once $module_path . 'fields.php';
  }



}

add_action('wp_enqueue_scripts', function () use ($modulos) {
  foreach ($modulos as $module) {
    $base_path = plugin_dir_path(__FILE__) . "includes/$module/";
    $base_url = plugin_dir_url(__FILE__) . "includes/$module/";

    // CSS
    if (file_exists($base_path . 'style.css')) {
      wp_enqueue_style(
        "serilon-{$module}-style",
        $base_url . 'style.css',
        [],
        '1.0'
      );
    }


    if (file_exists($base_path . 'script.js')) {
      wp_enqueue_script(
        "serilon-{$module}-script",
        $base_url . 'script.js',
        [], // dependências
        '1.0',
        true // in footer
      );
    }

  }
});

// Registra a categoria de widgets do Elementor
add_action('elementor/elements/categories_registered', function ($elements_manager) {
  $elements_manager->add_category(
    'track-widgets',
    [
      'title' => __('Track Widgets', 'text-domain'),
      'icon' => 'fa fa-plug',
    ]
  );
});
