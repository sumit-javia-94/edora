<?php 
$citation = get_sub_field('citation');
$auteur = get_sub_field('auteur');

if( ( isset($citation) && !empty($citation) ) || ( isset($auteur) && !empty($auteur) ) ): ?>
    <div class="edora-citation-section" data-aos="fade-up">
        <?php if(isset($citation) && !empty($citation)): ?>
            <div class="edora-citation-text" >
                <?= wp_kses_post($citation); ?>
            </div>
        <?php endif; 
        if(isset($auteur) && !empty($auteur)): ?>
            <div class="edora-citation-author" >
                <p>
                    <?= $auteur; ?>
                </p>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>