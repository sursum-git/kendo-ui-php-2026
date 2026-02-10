<?php

declare(strict_types=1);

namespace KendoPhp\Components;

use KendoPhp\Core\JsExpression;

/**
 * Base wrapper for Kendo UI components.
 */
abstract class AbstractKendoComponent
{
    /** @var array<string, mixed> */
    protected array $options = [];

    /** @var array<string, string|bool> */
    protected array $attrs = [];

    /** @var array<string, JsExpression|string> */
    protected array $eventHandlers = [];

    /** @var array<int, string> */
    protected array $cssClasses = [];

    protected ?string $content = null;

    public function __construct(?string $id = null)
    {
        if ($id !== null) {
            $this->id($id);
        }
    }

    abstract protected function widgetName(): string;

    abstract protected function elementTag(): string;

    public function id(string $id): static
    {
        $this->attrs['id'] = $id;

        return $this;
    }

    public function name(string $name): static
    {
        $this->attrs['name'] = $name;

        return $this;
    }

    public function class(string $class): static
    {
        $this->cssClasses[] = $class;

        return $this;
    }

    public function style(string $style): static
    {
        $this->attrs['style'] = $style;

        return $this;
    }

    public function disabled(bool $disabled = true): static
    {
        $this->attrs['disabled'] = $disabled;

        return $this;
    }

    public function readonly(bool $readonly = true): static
    {
        $this->attrs['readonly'] = $readonly;

        return $this;
    }

    public function placeholder(string $placeholder): static
    {
        $this->attrs['placeholder'] = $placeholder;

        return $this;
    }

    public function title(string $title): static
    {
        $this->attrs['title'] = $title;

        return $this;
    }

    public function dataAttr(string $key, string $value): static
    {
        $this->attrs['data-' . $key] = $value;

        return $this;
    }

    public function ariaAttr(string $key, string $value): static
    {
        $this->attrs['aria-' . $key] = $value;

        return $this;
    }

    public function attr(string $name, string|bool $value): static
    {
        $this->attrs[$name] = $value;

        return $this;
    }

    /**
     * @param mixed $value
     */
    public function option(string $name, mixed $value): static
    {
        $this->options[$name] = $value;

        return $this;
    }

    /**
     * @param array<string, mixed> $options
     */
    public function options(array $options): static
    {
        foreach ($options as $name => $value) {
            $this->option($name, $value);
        }

        return $this;
    }

    public function on(string $event, string|JsExpression $handler): static
    {
        $this->eventHandlers[$event] = $handler;

        return $this;
    }

    public function content(string $content): static
    {
        $this->content = $content;

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function getOptions(): array
    {
        return $this->options;
    }

    /**
     * @return array<string, string|bool>
     */
    public function getAttributes(): array
    {
        return $this->attrs;
    }

    /**
     * @return array<string, JsExpression|string>
     */
    public function getEventHandlers(): array
    {
        return $this->eventHandlers;
    }

    public function render(): string
    {
        return $this->renderElement() . PHP_EOL . $this->renderScript();
    }

    public function renderElement(): string
    {
        $tag = $this->elementTag();
        $attrs = $this->renderAttrs();

        if ($this->isSelfClosingTag($tag)) {
            return sprintf('<%s%s />', $tag, $attrs === '' ? '' : ' ' . $attrs);
        }

        return sprintf('<%s%s>%s</%s>', $tag, $attrs === '' ? '' : ' ' . $attrs, $this->content ?? '', $tag);
    }

    public function renderScript(): string
    {
        $id = $this->resolveId();
        $widgetName = $this->widgetName();
        $options = $this->buildInitializationOptions();

        return sprintf(
            "<script>\n$(function(){\n    $('#%s').%s(%s);\n});\n</script>",
            addslashes($id),
            $widgetName,
            $this->toJs($options)
        );
    }

    protected function resolveId(): string
    {
        if (!isset($this->attrs['id']) || $this->attrs['id'] === '') {
            $this->attrs['id'] = 'kendo_' . bin2hex(random_bytes(4));
        }

        return (string) $this->attrs['id'];
    }

    /**
     * @return array<string, mixed>
     */
    protected function buildInitializationOptions(): array
    {
        $options = $this->options;

        foreach ($this->eventHandlers as $event => $handler) {
            $options[$event] = $handler instanceof JsExpression ? $handler : JsExpression::raw($handler);
        }

        return $options;
    }

    protected function renderAttrs(): string
    {
        $this->resolveId();

        if ($this->cssClasses !== []) {
            $this->attrs['class'] = implode(' ', $this->cssClasses);
        }

        $compiled = [];
        foreach ($this->attrs as $name => $value) {
            if (is_bool($value)) {
                if ($value === true) {
                    $compiled[] = sprintf('%s="%s"', $name, $name);
                }

                continue;
            }

            $compiled[] = sprintf('%s="%s"', $name, htmlspecialchars($value, ENT_QUOTES, 'UTF-8'));
        }

        return implode(' ', $compiled);
    }

    protected function isSelfClosingTag(string $tag): bool
    {
        return in_array($tag, ['input', 'img', 'br', 'hr', 'meta', 'link'], true);
    }

    protected function toJs(mixed $value): string
    {
        if ($value instanceof JsExpression) {
            return $value->expression();
        }

        if (is_array($value)) {
            $isList = array_is_list($value);
            $parts = [];
            foreach ($value as $key => $item) {
                if ($isList) {
                    $parts[] = $this->toJs($item);
                    continue;
                }

                $parts[] = json_encode((string) $key, JSON_THROW_ON_ERROR) . ': ' . $this->toJs($item);
            }

            return $isList ? '[' . implode(', ', $parts) . ']' : '{' . implode(', ', $parts) . '}';
        }

        return json_encode($value, JSON_THROW_ON_ERROR);
    }

    /**
     * @param list<mixed> $args
     */
    protected static function runtimeCall(string $selector, string $widget, string $method, array $args = []): string
    {
        $encodedArgs = implode(', ', array_map(static fn (mixed $arg): string => json_encode($arg, JSON_THROW_ON_ERROR), $args));
        $argumentPart = $encodedArgs !== '' ? ', ' . $encodedArgs : '';

        return sprintf("$('{$selector}').data('%s').%s(%s);", $widget, $method, ltrim($argumentPart, ', '));
    }

    protected static function runtimeInvoke(string $selector, string $widget, string $method): string
    {
        return sprintf("$('{$selector}').data('%s').%s();", $widget, $method);
    }
}
