<?php

use Plandalf\Checkout\Classes\Markup;

require __DIR__.'/../classes/Markup.php';

$check = static function (bool $ok, string $message): void {
    if (!$ok) {
        throw new RuntimeException($message);
    }
};

foreach (['plandalf.dev', 'evilplandalf.dev', 'shop.plandalf.dev.example', 'shop.plandalf.dev:443', '-x.plandalf.dev',
          'a..plandalf.dev', 'a.plandalf.dev/path', 'a.plandalf.dev" onload="x', str_repeat('a', 64).'.plandalf.dev', []] as $host) {
    $check(!Markup::validHost($host), 'Bad host accepted');
}
$check(Markup::validHost(Markup::HOST) && Markup::validHost('a.shop-2.plandalf.dev'), 'Valid host rejected');
foreach (['', 'a/b', '<script>', '" onclick="x', 'https://example.org/', 'https://shop.test/x%22', []] as $slug) {
    $check(Markup::render('embed', compact('slug'), 'live') === '', 'Bad slug accepted');
}
$slug = 'https://shop.plandalf.dev/c/item_1-A/?a=b#section';
$button = Markup::render('checkout', [
    'slug' => $slug, 'label' => '<img onerror="bad"> &', 'class' => '', 'size' => '" onload="bad',
    'timer' => 'summer', 'mode' => 'bad', 'frame' => 'bad',
], 'test');
$check($button === '<button type="button" data-plandalf-present="item_1-A" data-plandalf-mode="test" data-plandalf-frame="modal" data-plandalf-size="&quot; onload=&quot;bad" data-plandalf-apply-promo="summer">&lt;img onerror=&quot;bad&quot;&gt; &amp;</button>', 'Button escaping or fallback');
$timer = Markup::render('timer', ['slug' => 'summer', 'frame' => 'banner'], 'test');
$check($timer === '<div data-plandalf-promo="summer" data-plandalf-frame="banner"></div>', 'Timer');
$inline = Markup::render('embed', ['slug' => 'item', 'mode' => 'live'], 'test');
$check($inline === '<div data-plandalf-mount="item" data-plandalf-mode="live"></div>', 'Checkout');
$page = '<body>'.$button.$inline.$timer.'</body>';
$once = Markup::inject($page, Markup::HOST);
$check(substr_count($once, 'plandalf-sdk.js') === 1 && Markup::inject($once, Markup::HOST) === $once, 'SDK count');
$check(Markup::inject($page, 'evil.test') === $page && Markup::inject('<body></body>', Markup::HOST) === '<body></body>', 'Unwanted SDK');
echo PHP_VERSION." markup checks passed\n";

if (is_file(__DIR__.'/../.sandbox/winter/plugins/plandalf/checkout/Plugin.php')) {
    require __DIR__.'/winter.php';
}
