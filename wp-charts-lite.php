<?php
/**
 * Plugin Name: WP Charts Lite
 * Description: Insertar gráficas Chart.js mediante shortcode.
 * Version: 1.0
 * Author: Osmar Novoa Escareño
 */

if (!defined('ABSPATH')) exit;

add_action('wp_head', function(){
    echo '<style>
    .chart-container {
        width: 100%;
        height: 100%;
        position: relative;
    }
    canvas.chartjs-render-monitor {
        width: 100% !important;
        height: 100% !important;
    }
    </style>';
});


// Cargar Chart.js CDN
function wpc_charts_enqueue() {
    wp_enqueue_script(
        'chartjs-cdn',
        'https://cdn.jsdelivr.net/npm/chart.js',
        array(),
        null,
        true
    );
}
add_action('wp_enqueue_scripts', 'wpc_charts_enqueue');

// Shortcode: [chart id="pie1" type="doughnut" data="300,50,100" labels="Rojo,Azul,Amarillo", dataset_label="dataset name"]
function wpc_chart_shortcode($atts) {

    $a = shortcode_atts(array(
        'id' => 'chart-' . rand(1000,9999),
        'type' => 'bar',
        'data' => '10,20,30',
        'labels' => 'A,B,C',
        'colors' => 'rgb(255,99,132),rgb(54,162,235),rgb(255,205,86)',
        'dataset_label' => 'dataset name',
    ), $atts);

    $chart_id = esc_attr($a['id']);
    $type     = esc_attr($a['type']);
    $data     = explode(',', $a['data']);
    $labels   = explode(',', $a['labels']);
    $colors   = explode(',', $a['colors']);
    $dataset_label   = esc_attr($a['dataset_label']);

    ob_start();
    ?>
    <div class="chart-container">
        <canvas id="<?php echo $chart_id; ?>"></canvas>
    </div>
    <script>
    document.addEventListener("DOMContentLoaded", function(){
        new Chart(document.getElementById("<?php echo $chart_id; ?>"), {
            type: "<?php echo $type; ?>",
            data: {
                labels: <?php echo json_encode($labels); ?>,
                datasets: [{
                    label: <?php echo $dataset_label; ?>,
                    data: <?php echo json_encode($data); ?>,
                    backgroundColor: <?php echo json_encode($colors); ?>
                }]
            },
             options: {
                responsive: true,
                maintainAspectRatio: false
             }
        });
    });
    </script>
    <?php
    return ob_get_clean();
}
add_shortcode('chart', 'wpc_chart_shortcode');