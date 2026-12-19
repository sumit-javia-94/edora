<?php 
$image = get_sub_field('image');
if( ( isset($image) && !empty($image) ) ): ?>
    <div class="edora-image-section" data-aos="fade-up">
        <img src="<?= $image['url']; ?>" alt="<?= $image['alt']; ?>">
    </div>
<?php endif; ?>