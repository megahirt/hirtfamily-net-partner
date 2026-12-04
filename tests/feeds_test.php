<?php
require __DIR__ . '/../partner/lib/feeds.php';
$fail = 0;
function check($cond, $msg) { global $fail; if (!$cond) { $fail++; fwrite(STDERR, "FAIL: $msg\n"); } }

$posts = parse_blog_feed(file_get_contents(__DIR__ . '/fixtures/feed.xml'), 4);
check(count($posts) === 4, 'limit 4 posts');
check($posts[0]['title'] === "Ben & Jerry's <test>", 'raw title');
check(substr($posts[0]['image'], -12) === '-300x169.jpg', 'prefers 300w jpg: ' . $posts[0]['image']);
check(substr($posts[1]['image'], -4) === '.png', 'finds png');
check($posts[2]['image'] === '', 'no image');
check($posts[0]['date'] === 'September 26, 2026', 'date format: ' . $posts[0]['date']);
check(parse_blog_feed('not xml', 4) === [], 'bad xml');

$t = microtime(true);
check(fetch_blog_posts('http://127.0.0.1:9/feed', 4) === [], 'unreachable feed');
check(microtime(true) - $t < 6, 'unreachable feed is quick');

$n = list_newsletters(__DIR__ . '/fixtures/sil/newsletters');
check(array_column($n, 'month') === ['2026-11', '2025-11', '2025-02', '2024-08'], 'newsletter months');
check(($n[0]['label'] ?? '') === 'November 2026', 'newsletter label');
check(list_newsletters('/nope') === [], 'missing dir');
check(h('a"<b') === 'a&quot;&lt;b', 'escape');

echo $fail ? "$fail failed\n" : "ok\n";
exit($fail ? 1 : 0);
