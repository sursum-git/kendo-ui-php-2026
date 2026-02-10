# kendo-ui-php-2026

Projeto PHP 8.2+ (sem framework) para encapsular componentes do **Kendo UI 2025.4.1321**.

## Objetivo atendido

- Cada componente Kendo possui uma classe wrapper PHP.
- O wrapper gera HTML + JavaScript de inicialização.
- Opções do Kendo são configuradas por métodos fluentes (`chainable`).
- Atributos HTML comuns são suportados por métodos dedicados.
- Eventos Kendo (`change`, `select`, `dataBound`, etc.) são suportados.
- Métodos de runtime são **estáticos**.

## Estrutura

```txt
src/
  Core/
    JsExpression.php
    KendoPageAssets.php
  Components/
    AbstractKendoComponent.php
    KendoTextBox.php
    KendoDropDownList.php
examples/
  basic.php
```

## Dependências front-end do Kendo (isoladas em classe)

Foi adicionada a classe `KendoPhp\Core\KendoPageAssets` para centralizar:

- versão do jQuery (default configurável para `4.0.0`),
- versão do Kendo UI (`2025.4.1321`),
- tema do Kendo,
- metatags comuns (viewport, mobile, description, http-equiv etc.).

Exemplo:

```php
<?php

use KendoPhp\Core\KendoPageAssets;

$assets = KendoPageAssets::defaults()
    ->jqueryVersion('4.0.0')
    ->kendoVersion('2025.4.1321')
    ->kendoTheme('default-v2');

echo $assets->renderHeadTags();
```

> Observação: uso do Kendo UI depende de licença/assinatura Telerik para produção.

## Instalação

```bash
composer install
```

## Uso rápido

```php
<?php

use KendoPhp\Components\KendoTextBox;

$input = (new KendoTextBox('customerName'))
    ->name('customerName')
    ->placeholder('Digite o nome')
    ->clearButton(true)
    ->on('change', 'onNameChange');

echo $input->render();
```

### Runtime (estático)

```php
<?php

use KendoPhp\Components\KendoDropDownList;

$js = KendoDropDownList::open('#customerType');
echo "<script>{$js}</script>";
```

## Exemplo completo

Veja `examples/basic.php` com 2 componentes (`TextBox` e `DropDownList`).
