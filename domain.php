<?php
domain::add('dawn/places', __DIR__, false, new domain([
		'folder' => 'dawn/places/',
		'heading' => 'AW Places',
		'local' => 'http://localhost/dawn/places/%subfol%/%site%/',
		'live' => 'https://%site%.amadeusweb.in/',
		'local-base' => 'http://localhost/dawn/places/%subfol%/',
		'live-base' => 'https://%subfol%.amadeusweb.in/',
	],
	['%folder%www', '%folder%tn/www', '%folder%tn/1/chennai'],
	[
		'india',
		'asia',
	],
));
