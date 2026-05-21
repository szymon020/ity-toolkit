<?php

namespace ITY\Features;

class DisableAutosave {

    public function __construct() {

		wp_deregister_script( 'autosave' );
    }
}
