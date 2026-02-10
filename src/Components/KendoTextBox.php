<?php

declare(strict_types=1);

namespace KendoPhp\Components;

/**
 * PHP wrapper for Kendo UI TextBox.
 */
final class KendoTextBox extends AbstractKendoComponent
{
    protected function widgetName(): string
    {
        return 'kendoTextBox';
    }

    protected function elementTag(): string
    {
        return 'input';
    }

    public function value(string $value): static
    {
        $this->attr('value', $value);

        return $this;
    }

    public function clearButton(bool $show = true): static
    {
        return $this->option('clearButton', $show);
    }

    public function fillMode(string $fillMode): static
    {
        return $this->option('fillMode', $fillMode);
    }

    public function rounded(string $rounded): static
    {
        return $this->option('rounded', $rounded);
    }

    public function size(string $size): static
    {
        return $this->option('size', $size);
    }

    public static function setValue(string $selector, string $value): string
    {
        return sprintf("$('{$selector}').data('kendoTextBox').value(%s);", json_encode($value, JSON_THROW_ON_ERROR));
    }

    public static function enable(string $selector, bool $enabled): string
    {
        return sprintf("$('{$selector}').data('kendoTextBox').enable(%s);", $enabled ? 'true' : 'false');
    }

    public static function refresh(string $selector): string
    {
        return "$('{$selector}').data('kendoTextBox').refresh();";
    }

    public static function destroy(string $selector): string
    {
        return "$('{$selector}').data('kendoTextBox').destroy();";
    }

    public static function trigger(string $selector, string $eventName): string
    {
        return sprintf(
            "$('{$selector}').data('kendoTextBox').trigger(%s);",
            json_encode($eventName, JSON_THROW_ON_ERROR)
        );
    }
}
