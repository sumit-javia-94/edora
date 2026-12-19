<?php 
$item = $args['item']; // This is the array you passed
$title = $item['titre'];
$pictogramme  = $item['pictogramme'];
$bouton  = $item['bouton'];
if( ( isset($title) && !empty($title) ) || ( isset($pictogramme) && !empty($pictogramme) ) || ( isset($bouton) && !empty($bouton) ) ): ?>
<div class="edora-cta-wrapper" data-aos="fade-up">
    <div class="edora-cta-sec grid-x grid-margin-x">
        <div class="cell large-8">
            <?php if(isset($title) && !empty($title)): ?>
                <div class="edora-cta-title">
                    <h4>
                        <?= $title; ?>
                    </h4>
                </div>
            <?php endif; 
            if(isset($bouton) && !empty($bouton)): ?>
                <div class="edora-cta-btn">
                    <a href="<?= $bouton['url']; ?>" target="<?= $bouton['target']; ?>" class="common-btn border-white edora-cta-btn">
                        <?= $bouton['title']; ?>
                        <?php if(function_exists('white_arr_svg')){ white_arr_svg(); } ?>
                    </a>
                </div>
            <?php endif;?>
        </div>
        <div class="cell large-4">
            <?php if(isset($pictogramme) && !empty($pictogramme)): ?>
                <div class="edora-cta-picto">
                    <img src="<?= $pictogramme; ?>" alt="<?= basename($pictogramme); ?>">
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php endif; ?>