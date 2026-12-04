<?php
// This file is generated. Do not modify it manually.
return array(
	'column' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'jcore/column',
		'title' => 'Jcore Column',
		'category' => 'design',
		'icon' => 'editor-justify',
		'description' => 'A column in a Jcore Grid, spanning one or more grid columns.',
		'textdomain' => 'jcore-ruudukko',
		'parent' => array(
			'jcore/grid'
		),
		'attributes' => array(
			'span' => array(
				'type' => 'number',
				'default' => 1
			),
			'useBreakpoints' => array(
				'type' => 'boolean',
				'default' => false
			),
			'breakpoints' => array(
				'type' => 'object',
				'default' => array(
					'xs' => 1,
					'md' => 2
				)
			)
		),
		'supports' => array(
			'anchor' => true,
			'html' => false,
			'reusable' => false,
			'background' => array(
				'backgroundImage' => true,
				'backgroundSize' => true
			),
			'spacing' => array(
				'margin' => true,
				'padding' => true
			),
			'color' => array(
				'background' => true,
				'text' => false
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css'
	),
	'grid' => array(
		'$schema' => 'https://schemas.wp.org/trunk/block.json',
		'apiVersion' => 3,
		'name' => 'jcore/grid',
		'title' => 'Jcore Grid',
		'category' => 'design',
		'icon' => 'grid-view',
		'description' => 'Lay out columns in a grid or as flex columns, either sized automatically or set per breakpoint.',
		'keywords' => array(
			'grid',
			'flex',
			'columns',
			'layout',
			'ruudukko'
		),
		'textdomain' => 'jcore-ruudukko',
		'attributes' => array(
			'blockType' => array(
				'type' => 'string',
				'default' => 'grid'
			),
			'autoSize' => array(
				'type' => 'boolean',
				'default' => true
			),
			'minSize' => array(
				'type' => 'string',
				'default' => ''
			),
			'breakpoints' => array(
				'type' => 'object',
				'default' => array(
					'xs' => 1,
					'md' => 2
				)
			),
			'centerRows' => array(
				'type' => 'boolean',
				'default' => false
			)
		),
		'allowedBlocks' => array(
			'jcore/column'
		),
		'supports' => array(
			'anchor' => true,
			'align' => array(
				'wide',
				'full'
			),
			'background' => array(
				'backgroundImage' => true,
				'backgroundSize' => true
			),
			'spacing' => array(
				'margin' => true,
				'padding' => true,
				'blockGap' => true,
				'__experimentalSkipSerialization' => array(
					'blockGap'
				)
			),
			'color' => array(
				'background' => true,
				'text' => false
			),
			'html' => false
		),
		'example' => array(
			'innerBlocks' => array(
				array(
					'name' => 'jcore/column',
					'innerBlocks' => array(
						array(
							'name' => 'core/paragraph',
							'attributes' => array(
								'content' => 'Lorem ipsum dolor sit amet.'
							)
						)
					)
				),
				array(
					'name' => 'jcore/column',
					'innerBlocks' => array(
						array(
							'name' => 'core/paragraph',
							'attributes' => array(
								'content' => 'Consectetur adipiscing elit.'
							)
						)
					)
				)
			)
		),
		'editorScript' => 'file:./index.js',
		'editorStyle' => 'file:./index.css',
		'style' => 'file:./style-index.css'
	)
);
