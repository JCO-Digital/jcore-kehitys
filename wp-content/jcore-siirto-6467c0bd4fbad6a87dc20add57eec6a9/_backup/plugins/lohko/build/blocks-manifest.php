<?php
// This file is generated. Do not modify it manually.
return array(
	'accordion-item' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'lohko/accordion-item',
		'version' => '0.1.0',
		'title' => 'Accordion Item',
		'category' => 'widgets',
		'icon' => 'text-page',
		'description' => 'Accordion Item',
		'parent' => array(
			'lohko/accordions'
		),
		'attributes' => array(
			'title' => array(
				'type' => 'string',
				'source' => 'html',
				'selector' => '.accordion-item__title',
				'default' => 'Accordion Title'
			),
			'id' => array(
				'type' => 'string',
				'source' => 'attribute',
				'attribute' => 'data-accordion-id',
				'selector' => '.wp-block-lohko-accordion-item'
			)
		),
		'example' => array(
			
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'wide',
				'full'
			),
			'background' => array(
				'backgroundImage' => true,
				'backgroundSize' => true
			),
			'color' => array(
				'background' => true,
				'text' => true
			)
		),
		'textdomain' => 'lohko',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css'
	),
	'accordions' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'lohko/accordions',
		'version' => '0.1.0',
		'title' => 'Accordions',
		'category' => 'widgets',
		'icon' => 'text-page',
		'description' => 'Accordions',
		'attributes' => array(
			
		),
		'example' => array(
			
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'wide',
				'full'
			),
			'color' => array(
				'background' => true,
				'text' => true
			),
			'interactivity' => true
		),
		'textdomain' => 'lohko',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'viewScriptModule' => 'file:./view.js'
	),
	'copyright-date' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'lohko/copyright-date',
		'version' => '0.1.0',
		'title' => 'Copyright Date',
		'category' => 'widgets',
		'icon' => 'text-page',
		'description' => 'A block that shows copyright date and Company name, either as a year interval or current year.',
		'attributes' => array(
			'showStartingYear' => array(
				'type' => 'boolean',
				'default' => false
			),
			'startingYear' => array(
				'type' => 'string',
				'default' => ''
			),
			'companyName' => array(
				'type' => 'string',
				'default' => ''
			)
		),
		'example' => array(
			
		),
		'supports' => array(
			'html' => false,
			'typography' => array(
				'fontSize' => true
			),
			'align' => array(
				'wide',
				'full'
			),
			'background' => array(
				'backgroundImage' => true,
				'backgroundSize' => true
			),
			'color' => array(
				'background' => true,
				'text' => true
			)
		),
		'textdomain' => 'lohko',
		'editorScript' => 'file:./index.js',
		'render' => 'file:./render.php'
	),
	'footer' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'lohko/footer',
		'version' => '0.1.0',
		'title' => 'Footer',
		'category' => 'widgets',
		'icon' => 'text-page',
		'description' => 'Standard footer that can be used as a base.',
		'attributes' => array(
			'copyrightShow' => array(
				'type' => 'boolean',
				'default' => true
			),
			'copyrightText' => array(
				'type' => 'string',
				'default' => 'Copyright'
			),
			'copyrightYear' => array(
				'type' => 'number',
				'default' => 0
			),
			'copyrightToCurrent' => array(
				'type' => 'boolean',
				'default' => false
			)
		),
		'example' => array(
			
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'wide',
				'full'
			),
			'background' => array(
				'backgroundImage' => true,
				'backgroundSize' => true
			),
			'color' => array(
				'background' => true,
				'text' => true
			)
		),
		'textdomain' => 'lohko',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'header' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'lohko/header',
		'version' => '0.1.0',
		'title' => 'Header',
		'category' => 'design',
		'icon' => 'align-wide',
		'description' => 'Site header with an optional logo, a menu and free content.',
		'attributes' => array(
			'menuLocation' => array(
				'type' => 'string',
				'default' => ''
			),
			'showLogo' => array(
				'type' => 'boolean',
				'default' => true
			),
			'showChildren' => array(
				'type' => 'boolean',
				'default' => false
			)
		),
		'example' => array(
			
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'wide',
				'full'
			),
			'background' => array(
				'backgroundImage' => true,
				'backgroundSize' => true
			),
			'color' => array(
				'background' => true,
				'text' => true
			),
			'spacing' => array(
				'padding' => true,
				'margin' => true
			)
		),
		'textdomain' => 'lohko',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'logocloud' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'lohko/logocloud',
		'version' => '0.1.0',
		'title' => 'Logo Cloud',
		'category' => 'widgets',
		'icon' => 'text-page',
		'description' => 'Block for logos',
		'example' => array(
			
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'wide',
				'full'
			),
			'background' => array(
				'backgroundImage' => true,
				'backgroundSize' => true
			),
			'color' => array(
				'background' => true,
				'text' => true
			)
		),
		'textdomain' => 'lohko',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css'
	),
	'nav-header' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'lohko/nav-header',
		'version' => '0.1.0',
		'title' => 'Navigation Header',
		'category' => 'navigation',
		'icon' => 'block-default',
		'description' => 'A wrapper block for navigation.',
		'attributes' => array(
			'scroll' => array(
				'type' => 'boolean',
				'default' => false
			),
			'sticky' => array(
				'type' => 'boolean',
				'default' => false
			)
		),
		'example' => array(
			
		),
		'supports' => array(
			'html' => false,
			'layout' => true,
			'align' => array(
				'wide',
				'full'
			),
			'background' => array(
				'backgroundImage' => true,
				'backgroundSize' => true
			),
			'color' => array(
				'background' => true,
				'text' => true
			)
		),
		'textdomain' => 'lohko',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css'
	),
	'navigation' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'lohko/navigation',
		'version' => '0.1.0',
		'title' => 'Navigation',
		'category' => 'navigation',
		'icon' => 'menu',
		'description' => 'Basic navigation for JCORE.',
		'attributes' => array(
			'menuLocation' => array(
				'type' => 'string',
				'default' => ''
			),
			'showLogo' => array(
				'type' => 'boolean',
				'default' => true
			),
			'showSearch' => array(
				'type' => 'boolean',
				'default' => true
			),
			'showChildren' => array(
				'type' => 'boolean',
				'default' => true
			)
		),
		'example' => array(
			
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'wide',
				'full'
			),
			'background' => array(
				'backgroundImage' => true,
				'backgroundSize' => true
			),
			'color' => array(
				'background' => true,
				'text' => true
			),
			'spacing' => array(
				'padding' => true,
				'margin' => false
			)
		),
		'textdomain' => 'lohko',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	),
	'rive-animation' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'lohko/rive-animation',
		'version' => '0.1.0',
		'title' => 'Rive Animation',
		'category' => 'widgets',
		'icon' => 'superhero',
		'description' => 'Insert Rive Animations',
		'attributes' => array(
			'riveFile' => array(
				'type' => 'number'
			),
			'riveFileUrl' => array(
				'type' => 'string',
				'default' => ''
			),
			'riveFileName' => array(
				'type' => 'string'
			),
			'stateMachineName' => array(
				'type' => 'string'
			)
		),
		'example' => array(
			
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'wide',
				'full'
			),
			'dimensions' => array(
				'minHeight' => true
			)
		),
		'textdomain' => 'lohko',
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css',
		'viewScript' => 'file:./view.js'
	),
	'simple-menu' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'lohko/simple-menu',
		'version' => '0.1.0',
		'title' => 'Simple Menu',
		'category' => 'navigation',
		'icon' => 'menu',
		'description' => 'Basic navigation for JCORE.',
		'attributes' => array(
			'menuLocation' => array(
				'type' => 'string',
				'default' => ''
			),
			'horizontal' => array(
				'type' => 'boolean',
				'default' => false
			),
			'showChildren' => array(
				'type' => 'boolean',
				'default' => false
			)
		),
		'example' => array(
			
		),
		'supports' => array(
			'html' => false,
			'align' => array(
				'wide',
				'full'
			),
			'background' => array(
				'backgroundImage' => true,
				'backgroundSize' => true
			),
			'color' => array(
				'background' => true,
				'text' => true
			),
			'spacing' => array(
				'padding' => true,
				'margin' => false
			)
		),
		'textdomain' => 'lohko',
		'editorScript' => 'file:./index.js',
		'style' => 'file:./style-index.css',
		'render' => 'file:./render.php'
	)
);
