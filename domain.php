<?php
domain::add('action', __DIR__, domain::SkipList, new domain([
		'folder' => 'h/2/action/',
		'heading' => 'Action Party',
		'local' => 'http://localhost/h/2/action/%subfol%/%site%/',
		'live' => 'https://%site%.legacy.amadeusweb.in/',
		'local-base' => 'http://localhost/h/2/action/%subfol%/',
		'live-base' => 'https://%subfol%.action.amadeusweb.in/',
	],
	['%folder%www', '%folder%tn/www'],//, '%folder%tn/1/chennai'],
	[
		'states',
	],
));
