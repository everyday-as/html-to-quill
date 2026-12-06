<?php

use Everyday\HtmlToQuill\HtmlConverter;

// Load this checkout with Composer dependencies, optionally supplied by the caller.
$loader=require ($argv[1] ?? dirname(__DIR__) . '/vendor/autoload.php');
$loader->addPsr4('Everyday\\HtmlToQuill\\', dirname(__DIR__) . '/src/', true);

// Keep the image protocols Quill allows and sanitize the others to about:blank.
$cases=[
	'http image'       => ['http://example.com/a.png', 'http://example.com/a.png'],
	'https image'      => ['https://example.com/a.png', 'https://example.com/a.png'],
	'relative image'   => ['/a.png', '/a.png'],
	'data image'       => ['data:image/png;base64,iVBORw0KGgo=', 'data:image/png;base64,iVBORw0KGgo='],
	'mixed-case data image' => ['DaTa:image/png;base64,iVBORw0KGgo=', 'DaTa:image/png;base64,iVBORw0KGgo='],
	'javascript image' => ['javascript:alert(1)', 'about:blank'],
	'mixed-case javascript image' => ['JaVaScRiPt:alert(1)', 'about:blank']
];
$converter=new HtmlConverter();
foreach ($cases as $label => [$src, $expected]) {
	// Check the source of the converted image embed.
	$op=$converter->convert('<p><img src="' . htmlspecialchars($src) . '"></p>')->getOps()[0];
	if (!$op->isEmbed() || $op->getInsert()!==['image' => $expected]) {
		throw new RuntimeException($label . ': ' . $op->toJson());
	}
}
echo "Image source regression checks passed.\n";