<?php

class Carcover_Search_Filter_Widget extends \Elementor\Widget_Base
{

    public function get_name(): string
    {
        return 'Carcover_Search_Filter_Widget';
    }

    public function get_title(): string
    {
        return esc_html__('Search Filter', 'carcover-addon');
    }

    public function get_icon(): string
    {
        return '';
    }

    public function get_categories(): array
    {
        return ['basic'];
    }

    public function get_keywords(): array
    {
        return ['carcover', 'search', 'filter'];
    }

    protected function register_controls()
    {

        $this->start_controls_section(
            'content_section',
            [
                'label' => esc_html__('Content', 'carcover-addon'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'title',
            [
                'label' => esc_html__('Title', 'carcover-addon'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Find your autopart',
                'label_block' => true,
            ]
        );

        $this->add_control(
            'desc',
            [
                'label' => esc_html__('Sub Title', 'carcover-addon'),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => 'Lorem Ipsum is simply dummy text of the printing and typesetting industry.',
                'label_block' => true,
            ]
        );

        $this->add_control(
            'button_text',
            [
                'label' => esc_html__('Button text', 'carcover-addon'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => 'Find Auto Parts',
                'label_block' => true,
            ]
        );

        $this->add_control(
            'subtitle',
            [
                'label' => esc_html__('Button Subtitle', 'carcover-addon'),
                'type' => \Elementor\Controls_Manager::TEXTAREA,
                'default' => 'Please fill in the criteria you are looking for',
                'label_block' => true,
            ]
        );


        $this->end_controls_section();
        /*****   END CONTROLS SECTION   ******/

        /*****   START CONTROLS SECTION   ******/

        $this->start_controls_section(
            'partdo_styling',
            [
                'label' => esc_html__(' Style', 'partdo'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Background::get_type(),
            [
                'name' => 'bg_color',
                'label' => esc_html__('Background Color', 'carcover-addon'),
                'types' => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} .klbth-module-search',
            ]
        );

        $this->add_control(
            'border_color',
            [
                'label' => esc_html__('	Border Color', 'carcover-addon'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .klbth-module-search' => 'border-color: {{value}};',
                ]
            ]
        );

        $this->add_control(
            'title_heading',
            [
                'label' => esc_html__('TITLE', 'carcover-addon'),
                'type' => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before'
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label' => esc_html__('Title Color', 'carcover-addon'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '',
                'selectors' => ['{{WRAPPER}} .entry-title' => 'color: {{VALUE}};']
            ]
        );

        $this->add_control(
            'title_hvrcolor',
            [
                'label' => esc_html__('Title Hover Color', 'carcover-addon'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '',
                'selectors' => ['{{WRAPPER}}  .entry-title:hover' => 'color: {{VALUE}};']
            ]
        );

        $this->add_control(
            'title_opacity_important_style',
            [
                'label' => esc_html__('Opacity', 'carcover-addon'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'min' => 0,
                'max' => 1,
                'step' => 0.1,
                'default' => '',
                'selectors' => ['{{WRAPPER}} .entry-title ' => 'opacity: {{VALUE}} ;']
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Text_Shadow::get_type(),
            [
                'name' => 'title_text_shadow',
                'selector' => '{{WRAPPER}} .entry-title',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'title_typo',
                'label' => esc_html__('Typography', 'carcover-addon'),

                'selector' => '{{WRAPPER}} .entry-title',

            ]
        );

        $this->add_control(
            'desc_heading',
            [
                'label' => esc_html__('DESCRIPTION', 'carcover-addon'),
                'type' => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before'
            ]
        );

        $this->add_control(
            'desc_border_color',
            [
                'label' => esc_html__('Border Color', 'carcover-addon'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .klbth-module-search .module-search-header' => 'border-bottom-color: {{value}};',
                ]
            ]
        );

        $this->add_control(
            'desc_color',
            [
                'label' => esc_html__('Description Color', 'carcover-addon'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '',
                'selectors' => ['{{WRAPPER}} .entry-description' => 'color: {{VALUE}};']
            ]
        );

        $this->add_control(
            'desc_hvrcolor',
            [
                'label' => esc_html__('Description Hover Color', 'carcover-addon'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '',
                'selectors' => ['{{WRAPPER}} .entry-description:hover' => 'color: {{VALUE}};']
            ]
        );

        $this->add_control(
            'desc_opacity_important_style',
            [
                'label' => esc_html__('Opacity', 'carcover-addon'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'min' => 0,
                'max' => 1,
                'step' => 0.1,
                'default' => '',
                'selectors' => ['{{WRAPPER}} .entry-description ' => 'opacity: {{VALUE}} ;']
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Text_Shadow::get_type(),
            [
                'name' => 'desc_text_shadow',
                'selector' => '{{WRAPPER}} .entry-description ',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'desc_typo',
                'label' => esc_html__('Typography', 'carcover-addon'),

                'selector' => '{{WRAPPER}} .entry-description',

            ]
        );

        $this->add_control(
            'button_subtitle_heading',
            [
                'label' => esc_html__('BUTTON SUBTITLE', 'carcover-addon'),
                'type' => \Elementor\Controls_Manager::HEADING,
                'separator' => 'before'
            ]
        );

        $this->add_control(
            'button_subtitle_color',
            [
                'label' => esc_html__('Button Subtitle Color', 'carcover-addon'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '',
                'selectors' => ['{{WRAPPER}} .service-description' => 'color: {{VALUE}};']
            ]
        );

        $this->add_control(
            'button_subtitle_hvrcolor',
            [
                'label' => esc_html__('Button Subtitle Hover Color', 'carcover-addon'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '',
                'selectors' => ['{{WRAPPER}}  .service-description:hover' => 'color: {{VALUE}};']
            ]
        );

        $this->add_control(
            'button_subtitle_opacity_important_style',
            [
                'label' => esc_html__('Opacity', 'carcover-addon'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'min' => 0,
                'max' => 1,
                'step' => 0.1,
                'default' => '',
                'selectors' => ['{{WRAPPER}} .service-description ' => 'opacity: {{VALUE}} ;']
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Text_Shadow::get_type(),
            [
                'name' => 'button_subtitle_text_shadow',
                'selector' => '{{WRAPPER}} .service-description',
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'button_subtitle_typo',
                'label' => esc_html__('Typography', 'carcover-addon'),

                'selector' => '{{WRAPPER}} .service-description',

            ]
        );

        $this->end_controls_section();
        /*****   END CONTROLS SECTION   ******/

        /*****   START CONTROLS SECTION   ******/
        $this->start_controls_section(
            'btn_styling',
            [
                'label' => esc_html__(' Button Style', 'partdo'),
                'tab' => \Elementor\Controls_Manager::TAB_STYLE
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Typography::get_type(),
            [
                'name' => 'btn_typo',
                'label' => esc_html__('Typography', 'carcover-addon'),

                'selector' => '{{WRAPPER}} button.btn  '
            ]
        );

        $this->add_control(
            'btn_opacity_important_style',
            [
                'label' => esc_html__('Opacity', 'carcover-addon'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'min' => 0,
                'max' => 1,
                'step' => 0.1,
                'default' => '',
                'selectors' => ['{{WRAPPER}} button.btn' => 'opacity: {{VALUE}} ;'],
            ]
        );

        $this->add_control(
            'btn_color',
            [
                'label' => esc_html__('Color', 'carcover-addon'),
                'type' => \Elementor\Controls_Manager::COLOR,
                'default' => '',
                'selectors' => ['{{WRAPPER}} button.btn' => 'color: {{VALUE}};']
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Border::get_type(),
            [
                'name' => 'btn_border',
                'label' => esc_html__('Border', 'carcover-addon'),
                'selector' => '{{WRAPPER}} button.btn ',
            ]
        );

        $this->add_responsive_control(
            'btn_border_radius',
            [
                'label' => esc_html__('Border Radius', 'carcover-addon'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => ['{{WRAPPER}} button.btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}} !important;'],
            ]
        );

        $this->add_responsive_control(
            'btn_padding',
            [
                'label' => esc_html__('Padding', 'carcover-addon'),
                'type' => \Elementor\Controls_Manager::DIMENSIONS,
                'size_units' => ['px'],
                'selectors' => ['{{WRAPPER}} button.btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};'],
            ]
        );

        $this->add_group_control(
            \Elementor\Group_Control_Background::get_type(),
            [
                'name' => 'btn_background',
                'label' => esc_html__('Background', 'carcover-addon'),
                'types' => ['classic', 'gradient'],
                'selector' => '{{WRAPPER}} button.btn',
            ]
        );

        $this->end_controls_section();
        /*****   END CONTROLS SECTION   ******/
    }

    protected function render()
    {
        $settings = $this->get_settings_for_display();
?>

        <div class="klbth-module klbth-module-search">
            <div class="module-body">
                <div class="module-search-header">
                    <h3 class="entry-title"><?php echo esc_html($settings['title']); ?></h3>
                    <div class="entry-description">
                        <p><?php echo esc_html($settings['desc']); ?></p>
                    </div>
                </div>
                <div class="module-search-form">

                    <?php if (true) : ?>
                        <form class="service-search-form cca_filter_form" id="klb-attribute-filter" action="<?php echo wc_get_page_permalink('shop'); ?>" method="get">

                            <div class="cca_select_type">
                                <?php
                                cca_form_input(0, 'type', 'Type', false);
                                ?>
                            </div>

                            <div class="cca_select_brand">
                                <?php
                                cca_form_input(null, 'brand', 'Brand', true);
                                ?>
                            </div>

                            <div class="cca_select_model">
                                <?php
                                cca_form_input(null, 'model', 'Model', true);
                                ?>
                            </div>

                            <div class="form-column button-column">
                                <button class="btn primary"><?php echo esc_html($settings['button_text']); ?></button>
                            </div>
                        </form>
                    <?php endif; ?>

                    <div class="service-description">
                        <p><?php echo esc_html($settings['subtitle']); ?></p>
                    </div>
                </div>
            </div>
        </div>
<?php
    }
}
