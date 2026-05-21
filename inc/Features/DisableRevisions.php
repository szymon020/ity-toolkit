<?php

namespace ITY\Features;

class DisableRevisions {

	public function __construct() {
		
		define( 'WP_POST_REVISIONS', FALSE );
	}
}
