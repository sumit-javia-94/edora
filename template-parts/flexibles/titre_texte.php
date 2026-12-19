<?php 
$item = $args['item']; // This is the array you passed
$title = $item['titre'];
$text  = $item['texte'];
if( ( isset($title) && !empty($title) ) || ( isset($text) && !empty($text) ) ): ?>
    <div class="edora-titretxt-sec flexible-sec">
        <div class="cell large-6">
            <?php if(isset($title) && !empty($title)): ?>
                <div class="edora-titretxt-title" data-aos="fade-up">
                    <h3>
                        <?= $title; ?>
                    </h3>
                </div>
            <?php endif; ?>
        </div>
        <?php if(isset($text) && !empty($text)): ?>
            <div class="edora-titretxt-text" data-aos="fade-up">
                <?= wp_kses_post($text); ?>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>