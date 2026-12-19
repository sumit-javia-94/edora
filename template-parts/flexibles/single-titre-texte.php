<?php 
$title = get_sub_field('titre');
$text  = get_sub_field('texte');
$bouton  = get_sub_field('bouton');

if( ( isset($title) && !empty($title) ) || ( isset($text) && !empty($text) ) ): ?>
    <div class="edora-titretxt-section title<?= get_row_index(); ?>" data-aos="fade-up">
        <?php if(isset($title) && !empty($title)): ?>
            <div class="edora-titretxt-title">
                <h4>
                    <?= $title; ?>
                </h4>
            </div>
        <?php endif; 
        if(isset($text) && !empty($text)): ?>
            <div class="edora-titretxt-text">
                <?= wp_kses_post($text); ?>
            </div>
        <?php endif; 
        if(isset($bouton) && !empty($bouton)): ?>
            <div class="edora-titretxt-button">
                <a href="<?= $bouton; ?>" target="_blank" class="common-btn">
                    <?= __('En savoir plus', 'edora'); ?>
                </a>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>