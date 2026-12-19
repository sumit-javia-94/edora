<?php 
$item = $args['item']; // This is the array you passed
$image_text = $item['image_text'];
$image__svg  = $item['image__svg'];
$image  = $item['image'];
$svg  = $item['svg'];
$titre  = $item['titre'];
$texte  = $item['texte'];
$col1 = ($image_text)? 1 : 2;
$col2 = ($image_text)? 2 : 1;
$class = ($image_text)? 'image-text' : 'text-image';
$image = ($image__svg)? $image : $svg;
$imagetype = ($image__svg)? 'image' : 'svg';
if( ( isset($titre) && !empty($titre) ) || ( isset($texte) && !empty($texte) ) ): ?>
    <div class="edora-imgtext-sec grid-x grid-margin-x <?= $class.' '.$imagetype; ?>">
        <div class="cell large-6" style="order:<?= $col1; ?>">
            <?php if($image): ?>
                <div class="edora-imgtext-img" data-aos="fade-up">
                    <img src="<?= $image; ?>" alt="<?= basename($image); ?>">
                </div>
            <?php endif; ?>
        </div>
        <div class="cell large-6" style="order:<?= $col2; ?>">
            <?php if(isset($titre) && !empty($titre)): ?>
                <div class="edora-imgtext-title" data-aos="fade-up">
                    <h3>
                        <?= $titre; ?>
                    </h3>
                </div>
            <?php endif;
            if(isset($texte) && !empty($texte)): ?>
                <div class="edora-imgtext-text" data-aos="fade-up">
                    <?= wp_kses_post($texte); ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>