<?php

use Everyday\HtmlToQuill\HtmlConverter;

// Load this checkout with Composer dependencies, optionally supplied by the caller.
$loader=require ($argv[1] ?? dirname(__DIR__) . '/vendor/autoload.php');
$loader->addPsr4('Everyday\\HtmlToQuill\\', dirname(__DIR__) . '/src/', true);

// Keep the link protocols Quill allows and sanitize the others to about:blank, as Quill does.
$cases=[
	'http link'       => ['http://example.com', 'http://example.com'],
	'https link'      => ['https://example.com', 'https://example.com'],
	'relative link'   => ['/page', '/page'],
	'mailto link'     => ['mailto:user@example.com', 'mailto:user@example.com'],
	'tel link'        => ['tel:+123456789', 'tel:+123456789'],
	'sms link'        => ['sms:+123456789', 'sms:+123456789'],
	'javascript link' => ['javascript:alert(1)', 'about:blank'],
	'data link'       => ['data:text/html,x', 'about:blank']
];
$converter=new HtmlConverter();
foreach ($cases as $label => [$href, $expected]) {
	// Check the link attribute on the converted link text.
	$op=$converter->convert('<p><a href="' . htmlspecialchars($href) . '">x</a></p>')->getOps()[0];
	if ($op->getAttribute('link')!==$expected) {
		throw new RuntimeException($label . ': ' . $op->toJson());
	}
}
echo "Link protocol regression checks passed.\n";