<?php
$afficher_le_cta = get_field('afficher_le_cta','option');
$titre_cta = get_field('titre_cta','option');
$titre_bouton = get_field('titre_bouton','option');
$lien = get_field('lien','option');
// template
$template_name = basename(get_page_template_slug( get_the_ID() ));
if( $template_name == 'template-filiere.php' ){ 
	$color_picker_a = get_field('color_picker_a');
	$color_picker_b = get_field('color_picker_b');
}
if(  isset($titre_cta) && !empty($titre_cta) &&  isset($lien) && !empty($lien) && $afficher_le_cta ){
	?>
	<!-- CTA block -->
	<div class="edora-cta-block">
		<div class="grid-x grid-margin-x">
			<div class="cell large-7">
				<h3>
					<?= $titre_cta; ?>
				</h3>
			</div>
			<div class="cell large-5">
				<div class="cta_btn">
					<a href="<?= $lien; ?>" class="common-btn border-sky">
						<?= $titre_bouton; 
						if( isset($color_picker_a) && !empty($color_picker_a) && isset($color_picker_b) && !empty($color_picker_b) ): ?>
                            <defs>
                                <linearGradient id="yellowGradient" x1="0%" y1="50%" x2="100%" y2="50%">
                                    <stop offset="0%" stop-color="<?= $color_picker_b; ?>"/>
                                    <stop offset="100%" stop-color="<?= $color_picker_a; ?>"/>  
                                </linearGradient>
                            </defs>
                        <?php 
                            $fill = 'url(#yellowGradient)';
                        else:
                            $fill = '#ffffff';
                        endif; ?>
						<svg xmlns="http://www.w3.org/2000/svg" width="20.002" height="20.001" viewBox="0 0 20.002 20.001">
							<g id="Group_138250" data-name="Group 138250" transform="translate(-3744 -637.999)">
								<path id="Subtraction_5" data-name="Subtraction 5" d="M18332,16096a10,10,0,1,1,10-10A10.011,10.011,0,0,1,18332,16096Zm-1.182-14.491-1.414,1.413,3.076,3.079-3.076,3.075,1.414,1.418,3.783-3.788a.994.994,0,0,0,0-1.413Z" transform="translate(-14578 -15438)" fill="<?= $fill; ?>"/>
							</g>
						</svg>
					</a>
				</div>
			</div>
		</div>
		<?php if( $template_name == 'template-filiere.php' ){ ?>
			<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="728.948" height="552.217" viewBox="0 0 728.948 552.217" class="circle-svg">
				<defs>
					<linearGradient id="linear-gradient" x1="0.764" x2="0.141" y2="0.425" gradientUnits="objectBoundingBox">
					<stop offset="0" stop-color="<?= ($color_picker_a)? $color_picker_a : '#ffd623'; ?>"/>
					<stop offset="1" stop-color="<?= ($color_picker_b)? $color_picker_b : '#f47d23'; ?>"/>
					</linearGradient>
				</defs>
				<path id="Path_190326" data-name="Path 190326" d="M72.92,374.394a362.763,362.763,0,0,0,51.937,187.743H283.6a241.784,241.784,0,0,1-89.008-187.743c0-133.971,108.828-242.8,242.8-242.8,134.154,0,242.8,108.828,242.8,242.8a242.2,242.2,0,0,1-88.825,187.743H749.931a362.765,362.765,0,0,0,51.937-187.743C801.868,173.071,638.717,9.92,437.394,9.92S72.92,173.071,72.92,374.394" transform="translate(-72.92 -9.92)" fill="url(#linear-gradient)"/>
			</svg>
		<?php }else{ ?>
			<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="728.948" height="552.217" viewBox="0 0 728.948 552.217" class="circle-svg">
				<defs>
					<linearGradient id="linear-gradient" x1="0.764" x2="0.141" y2="0.425" gradientUnits="objectBoundingBox">
						<stop offset="0" stop-color="#F4E41A"/>
						<stop offset="1" stop-color="#29B051"/>
					</linearGradient>
				</defs>
				<path id="Path_190326" data-name="Path 190326" d="M72.92,374.394a362.763,362.763,0,0,0,51.937,187.743H283.6a241.784,241.784,0,0,1-89.008-187.743c0-133.971,108.828-242.8,242.8-242.8,134.154,0,242.8,108.828,242.8,242.8a242.2,242.2,0,0,1-88.825,187.743H749.931a362.765,362.765,0,0,0,51.937-187.743C801.868,173.071,638.717,9.92,437.394,9.92S72.92,173.071,72.92,374.394" transform="translate(-72.92 -9.92)" fill="url(#linear-gradient)"/>
			</svg>
		<?php } ?>
	</div>
	<?php
}