<?php

declare(strict_types=1);

// Felder für Personen-Module in tl_module
$GLOBALS['TL_DCA']['tl_module']['fields']['person_groups'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['person_groups'],
    'exclude' => true,
    'inputType' => 'checkbox',
    'foreignKey' => 'tl_member_group.name',
    'eval' => ['multiple' => true, 'tl_class' => 'w50 clr'],
    'sql' => 'blob NULL',
];

$GLOBALS['TL_DCA']['tl_module']['fields']['person_sortBy'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['person_sortBy'],
    'exclude' => true,
    'inputType' => 'select',
    'options' => ['lastname_asc', 'lastname_desc', 'firstname_asc', 'firstname_desc', 'dateAdded_asc', 'dateAdded_desc'],
    'reference' => &$GLOBALS['TL_LANG']['tl_module']['person_sortBy_options'],
    'eval' => ['tl_class' => 'w50'],
    'sql' => "varchar(32) NOT NULL default 'lastname_asc'",
];

$GLOBALS['TL_DCA']['tl_module']['fields']['person_perPage'] = [
    'label' => &$GLOBALS['TL_LANG']['tl_module']['person_perPage'],
    'exclude' => true,
    'inputType' => 'text',
    'eval' => ['rgxp' => 'natural', 'tl_class' => 'w50'],
    'default' => 0,
    'sql' => 'smallint(5) unsigned NOT NULL default 0',
];

// Paletten (nutzen Contaos native Felder jumpTo, imgSize und customTpl)
$GLOBALS['TL_DCA']['tl_module']['palettes']['person_list'] =
    '{title_legend},name,headline,type;' .
    '{person_legend},person_groups,person_sortBy,person_perPage;' .
    '{redirect_legend:hide},jumpTo;' .
    '{image_legend:hide},imgSize;' .
    '{template_legend:hide},customTpl;' .
    '{protected_legend:hide},protected;' .
    '{expert_legend:hide},guests,cssID';

$GLOBALS['TL_DCA']['tl_module']['palettes']['person_reader'] =
    '{title_legend},name,headline,type;' .
    '{person_legend},person_groups;' .
    '{image_legend:hide},imgSize;' .
    '{template_legend:hide},customTpl;' .
    '{protected_legend:hide},protected;' .
    '{expert_legend:hide},guests,cssID';
