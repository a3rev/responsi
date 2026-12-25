<?php

/*-----------------------------------------------------------------------------------*/
/* ResponsiFramework */
/*-----------------------------------------------------------------------------------*/

define( 'RESPONSI_FRAMEWORK_VERSION', '8.8.5' );

// Customizer values posted in a request are used only inside the Customizer preview.
if ( isset( $_POST['customized'] ) && ! ( is_customize_preview() && current_user_can( 'customize' ) ) ) {
	unset( $_POST['customized'], $_REQUEST['customized'] );
}

require_once ( 'functions/admin-init.php' );					// Framework Init

/*-----------------------------------------------------------------------------------*/
/* You can add custom functions below */
/*-----------------------------------------------------------------------------------*/


/*-----------------------------------------------------------------------------------*/
/* Don't add any code below here or the sky will fall down */
/*-----------------------------------------------------------------------------------*/

?>
