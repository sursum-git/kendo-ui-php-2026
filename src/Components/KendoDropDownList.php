<?php

declare(strict_types=1);

namespace KendoPhp\Components;

/**
 * PHP wrapper for Kendo UI DropDownList.
 */
final class KendoDropDownList extends AbstractKendoComponent
{
    /** @var array<int, array{value:string,text:string,selected:bool}> */
    private array $items = [];

    protected function widgetName(): string
    {
        return 'kendoDropDownList';
    }

    protected function elementTag(): string
    {
        return 'select';
    }

    public function dataTextField(string $field): static
    {
        return $this->option('dataTextField', $field);
    }

    public function dataValueField(string $field): static
    {
        return $this->option('dataValueField', $field);
    }

    public function optionLabel(string $label): static
    {
        return $this->option('optionLabel', $label);
    }

    public function filter(string $mode): static
    {
        return $this->option('filter', $mode);
    }

    public function dataSource(array $dataSource): static
    {
        return $this->option('dataSource', $dataSource);
    }

    public function item(string $value, string $text, bool $selected = false): static
    {
        $this->items[] = ['value' => $value, 'text' => $text, 'selected' => $selected];

        return $this;
    }

    public function renderElement(): string
    {
        $attrs = $this->renderAttrs();
        $optionsHtml = array_map(
            static fn (array $item): string => sprintf(
                '<option value="%s"%s>%s</option>',
                htmlspecialchars($item['value'], ENT_QUOTES, 'UTF-8'),
                $item['selected'] ? ' selected="selected"' : '',
                htmlspecialchars($item['text'], ENT_QUOTES, 'UTF-8')
            ),
            $this->items
        );

        return sprintf('<select%s>%s</select>', $attrs === '' ? '' : ' ' . $attrs, implode('', $optionsHtml));
    }

    public static function setValue(string $selector, string $value): string
    {
        return sprintf("$('{$selector}').data('kendoDropDownList').value(%s);", json_encode($value, JSON_THROW_ON_ERROR));
    }

    public static function select(string $selector, int $index): string
    {
        return sprintf("$('{$selector}').data('kendoDropDownList').select(%d);", $index);
    }

    public static function open(string $selector): string
    {
        return "$('{$selector}').data('kendoDropDownList').open();";
    }

    public static function close(string $selector): string
    {
        return "$('{$selector}').data('kendoDropDownList').close();";
    }

    public static function enable(string $selector, bool $enabled): string
    {
        return sprintf("$('{$selector}').data('kendoDropDownList').enable(%s);", $enabled ? 'true' : 'false');
    }

    public static function readDataSource(string $selector): string
    {
        return "$('{$selector}').data('kendoDropDownList').dataSource.read();";
    }

    public static function refresh(string $selector): string
    {
        return "$('{$selector}').data('kendoDropDownList').refresh();";
    }

    public static function destroy(string $selector): string
    {
        return "$('{$selector}').data('kendoDropDownList').destroy();";
    }

    public static function trigger(string $selector, string $eventName): string
    {
        return sprintf(
            "$('{$selector}').data('kendoDropDownList').trigger(%s);",
            json_encode($eventName, JSON_THROW_ON_ERROR)
        );
    }
}
