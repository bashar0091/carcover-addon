<?php

class cca_widget_search_filter_v2 extends WP_Widget
{
    function __construct()
    {
        $widget_ops = array(
            'classname' => 'cca_search_filter_widget_v2',
            'description' => esc_html__('Display the search filter', 'partdo-core')
        );

        parent::__construct(
            'cca_search_filter_v2',
            esc_html__('Car Cover Search Filter', 'partdo-core'),
            $widget_ops
        );
    }

    function widget($args, $instance)
    {
        extract($args);

        $title = apply_filters('widget_title', $instance['title'] ?? '');
        $subtitle = $instance['subtitle'] ?? '';
        $attribute_items = $instance['attribute_items'] ?? '';

        echo $before_widget;
?>
        <div class="widget-body">
            <h4 class="widget-title"><?php echo esc_html($title); ?></h4>

            <div class="entry-description">
                <p><?php echo esc_html($subtitle); ?></p>
            </div>

            <?php if (true) : ?>
                <?php echo do_shortcode('[cca_load_form]'); ?>
            <?php endif; ?>

        </div>
    <?php
        echo $after_widget;
    }

    function update($new_instance, $old_instance)
    {
        $instance = array();
        $instance['title'] = sanitize_text_field($new_instance['title']);
        $instance['subtitle'] = sanitize_text_field($new_instance['subtitle']);
        $instance['attribute_items'] = sanitize_text_field($new_instance['attribute_items']);
        return $instance;
    }

    function form($instance)
    {
        $title = $instance['title'] ?? 'Find Your Part';
        $subtitle = $instance['subtitle'] ?? '';
        $attribute_items = $instance['attribute_items'] ?? '';
    ?>
        <p>
            <label>Title</label>
            <input class="widefat" name="<?php echo $this->get_field_name('title'); ?>" value="<?php echo esc_attr($title); ?>">
        </p>

        <p>
            <label>Subtitle</label>
            <input class="widefat" name="<?php echo $this->get_field_name('subtitle'); ?>" value="<?php echo esc_attr($subtitle); ?>">
        </p>

        <p>
            <label>Attribute Items (comma separated)</label>
            <input class="widefat" name="<?php echo $this->get_field_name('attribute_items'); ?>" value="<?php echo esc_attr($attribute_items); ?>">
        </p>
<?php
    }
}

function cca_widget_search_filter_v2_init()
{
    register_widget('cca_widget_search_filter_v2');
}
add_action('widgets_init', 'cca_widget_search_filter_v2_init');
