<?php
// Helpers for the partner page: blog RSS and newsletter folders.

function h($s)
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

// Latest posts from a WordPress RSS feed. Returns [] on any failure.
function fetch_blog_posts($url, $limit = 4)
{
    if (!function_exists('curl_init')) return [];
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_CONNECTTIMEOUT => 3,
        CURLOPT_TIMEOUT => 5,
    ]);
    $xml = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    if ($xml === false || $code >= 400) return [];
    return parse_blog_feed($xml, $limit);
}

function parse_blog_feed($xml, $limit)
{
    $prev = libxml_use_internal_errors(true);
    $rss = simplexml_load_string($xml, 'SimpleXMLElement', LIBXML_NOCDATA);
    libxml_clear_errors();
    libxml_use_internal_errors($prev);
    if ($rss === false || !isset($rss->channel->item)) return [];

    $posts = [];
    foreach ($rss->channel->item as $item) {
        if (count($posts) >= $limit) break;
        $desc = (string) $item->description;
        preg_match_all('#https://[^\s"\']+\.(?:jpe?g|png|webp)#i', $desc, $m);
        $image = '';
        foreach ($m[0] as $u) {
            if (preg_match('#-300x\d+\.#', $u)) { $image = $u; break; }
        }
        if ($image === '' && $m[0]) $image = $m[0][0];
        try {
            $date = (new DateTime((string) $item->pubDate))->format('F j, Y');
        } catch (Exception $e) {
            $date = '';
        }
        $posts[] = [
            'title' => (string) $item->title,
            'link' => (string) $item->link,
            'date' => $date,
            'image' => $image,
        ];
    }
    return $posts;
}

// Newest YYYY-MM newsletter folders in $dir.
function list_newsletters($dir, $limit = 4)
{
    if (!is_dir($dir)) return [];
    $months = [];
    foreach (glob(rtrim($dir, '/') . '/*', GLOB_ONLYDIR) as $path) {
        $name = basename($path);
        if (preg_match('/^\d{4}-\d{2}$/', $name)) $months[] = $name;
    }
    rsort($months);
    $out = [];
    foreach (array_slice($months, 0, $limit) as $month) {
        $d = DateTime::createFromFormat('!Y-m', $month);
        $out[] = ['month' => $month, 'label' => $d ? $d->format('F Y') : $month];
    }
    return $out;
}
