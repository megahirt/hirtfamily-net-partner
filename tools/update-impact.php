<?php
// Refreshes partner/data/impact.json from the SIL Language Technology impact dashboard.
// Run it once a quarter:  php tools/update-impact.php
// Then upload partner/data/impact.json to the server.

$api = 'https://metrics.languagetechnology.org/api/';
$out = __DIR__ . '/../partner/data/impact.json';

function get_json($url)
{
    $ctx = stream_context_create(['http' => ['timeout' => 20, 'header' => "Accept: application/json\r\n"]]);
    $body = @file_get_contents($url, false, $ctx);
    $data = $body === false ? null : json_decode($body, true);
    if (!is_array($data)) {
        fwrite(STDERR, "Could not read $url. Nothing was changed.\n");
        exit(1);
    }
    return $data;
}

$apps = get_json($api . 'apps');
$fonts = get_json($api . 'fonts');
$products = get_json($api . 'products');

$byName = [];
foreach ($products['products'] as $p) $byName[$p['name']] = $p['metrics'];

$trend = [];
foreach ($apps['trend'] as $t) {
    if (!empty($t['installs'])) $trend[] = ['date' => $t['date'], 'installs' => (int) $t['installs']];
}
$fontViews = 0;
foreach ($fonts['fonts'] as $f) $fontViews += (int) ($f['metrics']['lifetimeViews'] ?? 0);

$data = [
    'asOf' => $apps['month'],
    'scriptureInstalls' => end($trend)['installs'],
    'trend' => $trend,
    'appLanguages' => (int) $apps['totals']['languages'],
    'appCountries' => (int) $apps['totals']['countries'],
    'fontViews' => $fontViews,
    'keymanLanguages' => (int) ($byName['Keyman']['languages_impacted'] ?? 0),
];

if (count($trend) < 2 || !$data['scriptureInstalls']) {
    fwrite(STDERR, "The dashboard data looked incomplete. Nothing was changed.\n");
    exit(1);
}

file_put_contents($out, json_encode($data, JSON_PRETTY_PRINT) . "\n");
printf("Updated %s (as of %s): %s installs, %s languages, %s font views, Keyman %s languages.\n",
    realpath($out), $data['asOf'], number_format($data['scriptureInstalls']), number_format($data['appLanguages']),
    number_format($data['fontViews']), number_format($data['keymanLanguages']));
