<?php
DEFINE('DOMAINFILE', __DIR__ . '/whois/network/domains.tsv');

$site = pathinfo(SITEPATH, PATHINFO_FILENAME);
define('SITENAME', $site == 'www' ? 'cmflx' : $site);

include_once __DIR__ . '/../../../spring/entry.php';
variable('NetworkMenuName', 'Action Party');

runFrameworkFile('site/begin');
