<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use KendoPhp\Components\KendoDropDownList;
use KendoPhp\Components\KendoTextBox;

$textBox = (new KendoTextBox('customerName'))
    ->name('customerName')
    ->class('k-input-lg')
    ->placeholder('Digite o nome do cliente')
    ->title('Nome do cliente')
    ->dataAttr('tracking', 'customer-name')
    ->ariaAttr('label', 'Nome do cliente')
    ->clearButton(true)
    ->on('change', 'onCustomerNameChange');

$dropDown = (new KendoDropDownList('customerType'))
    ->name('customerType')
    ->style('width: 260px;')
    ->optionLabel('Selecione um tipo')
    ->dataTextField('text')
    ->dataValueField('value')
    ->filter('contains')
    ->item('pf', 'Pessoa Física')
    ->item('pj', 'Pessoa Jurídica')
    ->on('select', 'onCustomerTypeSelect')
    ->on('dataBound', 'onCustomerTypeDataBound');

?><!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exemplo Kendo Wrapper PHP</title>
</head>
<body>
<h1>Exemplo de Wrappers Kendo UI (PHP puro)</h1>

<div style="margin-bottom: 16px;">
    <?= $textBox->render(); ?>
</div>

<div style="margin-bottom: 16px;">
    <?= $dropDown->render(); ?>
</div>

<script>
    function onCustomerNameChange(e) {
        console.log('Nome alterado', e.sender.value());
    }

    function onCustomerTypeSelect(e) {
        console.log('Tipo selecionado', e.item);
    }

    function onCustomerTypeDataBound() {
        console.log('DropDown carregado');
    }

    // Exemplo de métodos estáticos para runtime (regra IMPORTANT 1)
    // KendoTextBox::setValue('#customerName', 'Novo nome');
    // KendoDropDownList::open('#customerType');
</script>
</body>
</html>
