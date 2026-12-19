<?php
/**
 * Template name: A propos
 */

get_header();
// Top banner
$introduction = get_field('introduction');
$slider_photo = get_field('slider_photo');

// Notre mission
$sur_titre = get_field('sur-titre');
$titre = get_field('titre');
$texte = get_field('texte');
$picto_texte = get_field('picto_texte');
// Bandeau
$btitre = get_field('btitre');
$btexte = get_field('btexte');

// Priorites
$ptitre = get_field('ptitre');

// Equipe
$etitre = get_field('etitre');
if( ( isset($slider_photo) && !empty($slider_photo) ) || ( isset($introduction) && !empty($introduction) ) ):
?>
<!-- Banner section -->
 <section class="edora-abanner-section">
    <div class="edora-abanner-content" data-aos="fade-up">
        <?php if( isset($introduction) && !empty($introduction) ) : ?>
            <div class="grid-container">
                <div class="edora-abanner-intro">
                    <?= $introduction; ?>
                </div>
            </div>
        <?php endif;
        if( isset($slider_photo) && !empty($slider_photo) ) : ?>
            <div class="edora-abanner-slider" id="photo-lists">
                <?php foreach( $slider_photo as $photo ) : ?>
                    <div class="edora-abanner-slider-item">
                        <img src="<?= $photo['url']; ?>" alt="<?= $photo['alt']; ?>">
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
 </section>
<?php
endif;
if( ( isset($sur_titre) && !empty($sur_titre) ) || ( isset($titre) && !empty($titre) ) || ( isset($texte) && !empty($texte) ) || ( isset($picto_texte) && !empty($picto_texte) ) ):
    $col_picto = ( count($picto_texte) === 6 ) ? 'has-six-col' : '';
?>
<!-- Our mission section -->
 <section class="edora-ourmission-section">
    <div class="grid-container">
        <?php
            if( isset($sur_titre) && !empty($sur_titre) ) : ?>
                <div class="edora-ourmission-surtitre">
                    <p class="sub-head">
                        <?= $sur_titre; ?>
                    </p>
                </div>
            <?php endif; ?>
        <div class="edora-ourmission-content">
            <div class="grid-x grid-margin-x">
                <div class="cell large-6">
                    <div class="ourmission-left" data-aos="fade-right">
                        <?php  
                        if( isset($titre) && !empty($titre) ) : ?>
                            <div class="edora-ourmission-titre">
                                <h3>
                                    <?= $titre; ?>
                                </h3>    
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="cell large-6">
                    <?php if( isset($texte) && !empty($texte) ) : ?>
                        <div class="edora-ourmission-texte" data-aos="fade-left">
                            <?= $texte; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php if( isset($picto_texte) && !empty($picto_texte) ) : ?>
            <div class="edora-picto-texte <?= $col_picto; ?>" data-aos="fade-up">
                <?php foreach( $picto_texte as $lpicto ) : ?>
                    <div class="edora-picto-texte-item">
                        <div class="edora-picto-wrap">
                                <?php if( isset($lpicto['picto']) && !empty($lpicto['picto']) ) : ?>
                                    <div class="edora-picto">
                                        <img src="<?= $lpicto['picto']; ?>" alt="<?= basename($lpicto['picto']); ?>">
                                    </div>
                                <?php endif; ?>
                                <div class="edora-text-wrap">
                                    <?php
                                    if( isset($lpicto['titre']) && !empty($lpicto['titre']) ) : ?>
                                    <div class="edora-picto-title">
                                        <h5>
                                            <?= $lpicto['titre']; ?>
                                        </h5>
                                    </div>
                                <?php endif;
                                if( isset($lpicto['texte']) && !empty($lpicto['texte']) ) : ?>
                                    <div class="edora-picto-texte-info">
                                        <?= $lpicto['texte']; ?>
                                    </div>
                                <?php endif;
                                ?>
                            </div>
                        </div> 
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
 </section>
<?php endif; 
if( ( isset($btitre) && !empty($btitre) ) || ( isset($btexte) && !empty($btexte) ) ): ?>
    <!-- Bandeau section -->
    <section class="edora-bandeau-section">
        <div class="grid-container">
            <div class="grid-x edora-bandeau-content">
                <div class="cell large-6">
                    <div class="bandeau-left" data-aos="fade-right">
                        <?php if( isset($btitre) && !empty($btitre) ) : ?>
                            <div class="edora-bandeau-titre">
                                <h3>
                                    <?= $btitre; ?>
                                </h3>
                            </div>
                        <?php endif;
                        if( isset($btexte) && !empty($btexte) ) : ?>
                            <div class="edora-bandeau-texte">   
                                <?= $btexte; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php endif;
if( ( isset($ptitre) && !empty($ptitre) ) && ( have_rows('liste_des_priorites') ) ): ?>
    <!-- Priorités section -->
    <section class="edora-priorites-section">
        <div class="grid-container">
            <div class="edora-priorites-content">
                <div class="edora-priorites-titre">
                    <h2>
                        <?= $ptitre; ?>
                    </h2>
                </div>
                <div class="cartes-wrap">
                    <div class="cartes-repeater-wrapper cartes-repeater-wrapperss">
                        <?php $ci=1; 
                        $color_arr = array('ser_one','ser_two','ser_three','ser_four','ser_five');
                        static $i = 0;
                        while( have_rows('liste_des_priorites') ): the_row(); 
                            $c_titre = get_sub_field('titre');           
                            $c_texte = get_sub_field('texte');
                            $class = $color_arr[$i % count($color_arr)];
                            if( ( isset($c_titre) && !empty($c_titre) ) && ( isset($c_texte) && !empty($c_texte) ) ):
                        ?>
                            <div class="cartes-card">
                                <div class="cartes-items cartes-itemss">
                                    <div class="grid-x grid-margin-x">
                                        <div class="cell large-4">
                                            <div class="cartes-wrapss">
                                                <div class="cartes-serial <?= $class; ?>">
                                                    <span><?php echo ($ci<10) ? '0'.$ci : $ci; ?></sp>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="cell large-8">
                                            <div class="cartes-content">
                                                <div class="c-titre">
                                                    <h4><?php echo $c_titre; ?></h4>
                                                </div>
                                                <div class="c-texte" >
                                                    <?php echo $c_texte; ?>
                                                </div>	
                                            </div>
                                        </div>		
                                    </div>
                                </div>
                            </div>
                        <?php endif; $ci++; $i++; endwhile; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php endif;
if( ( isset($etitre) && !empty($etitre) ) && ( have_rows('listes') ) ): ?>
    <!-- Our team section -->
    <section class="edora-team-section">
        <div class="grid-container">
            <div class="edora-team-content" data-aos="fade-up">
                <div class="edora-team-titre">
                    <h3>
                        <?= $etitre; ?>
                    </h3>
                </div> 
            </div>
            <div class="edora-tabbing" data-aos="fade-up">
            <ul>
                <?php $ni=1; while(have_rows('listes')): the_row();
                    $f_title = get_sub_field('titre');
                    $f_flexibles = get_sub_field('mem_listes');
                    if( isset($f_title) && !empty($f_title) &&  isset($f_flexibles) && !empty($f_flexibles) ){ ?>
                        <li>
                            <a href="#tab<?= $ni; ?>">
                                <?= $f_title; ?>
                            </a>
                        </li>
                    <?php }
                $ni++; endwhile; ?> 
            </ul>
            <div class="edora-flexible-content">
                <?php $ti=1; 
                while(have_rows('listes')): the_row();
                    $f_flexibles = get_sub_field('mem_listes');
                    foreach( $f_flexibles as $lmember ) : 
                        $lintroduction = $lmember['introduction'];
                        $lliste = $lmember['liste'];
                    ?>
                    <div class="edora-flexible-tab" id="tab<?= $ti; ?>">
                        <?php if( isset($lintroduction) && !empty($lintroduction) ) : ?>
                            <div class="edora-flexible-introduction">
                                <p>
                                    <?= $lintroduction; ?>
                                </p>
                            </div>
                        <?php endif; 
                        if( isset($lliste) && !empty($lliste) ) : ?>
                            <div class="member-lists grid-x grid-margin-x">
                                <?php foreach( $lliste as $lmember ) : 
                                    $lmemberimg = ( isset($lmember['photo']) && !empty($lmember['photo']) ) ? $lmember['photo'] : theme_path.'/assets/images/member-placeholder.svg';
                                    $lnom = $lmember['nom'];
                                    $lfonction = $lmember['fonction'];
                                    $lien_de_contact = $lmember['lien_de_contact'];

                                ?>
                                    <div class="cell large-3">
                                        <div class="member-list">
                                            <div class="member-wrapper">
                                                <div class="member-image">
                                                    <img src="<?= $lmemberimg; ?>" alt="<?= basename($lmemberimg); ?>">
                                                </div>
                                                    <?php if( isset($lnom) && !empty($lnom) ) : ?>
                                                        <div class="member-name">
                                                            <h5>
                                                                <?= $lnom; ?>
                                                            </h5>
                                                        </div>
                                                    <?php endif;
                                                    if( isset($lfonction) && !empty($lfonction) ) : ?>
                                                        <div class="member-function">
                                                            <p>
                                                                <?= $lfonction; ?>
                                                            </p>
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            <?php
                                            if( isset($lien_de_contact) && !empty($lien_de_contact) ) : ?>
                                                <div class="member-contact">
                                                    <a class="common-btn" href="<?= $lien_de_contact['url']; ?>" target="<?= $lien_de_contact['target']; ?>">
                                                        <?= $lien_de_contact['title']; ?>
                                                        <img src="<?= theme_path; ?>/assets/images/blue-arr.svg" alt="blue-arr">
                                                    </a>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <?php
                    $ti++; endforeach; 
                endwhile;
                ?> 
            </div>
        </div>        
    </section>
<?php endif;
get_footer();