<?php

declare(strict_types=1);

namespace KendoPhp\Core;

/**
 * Responsible for rendering common <head> assets/tags used by Kendo UI pages.
 *
 * This class isolates dependency versions (jQuery + Kendo UI) and common meta tags.
 */
final class KendoPageAssets
{
    private string $jqueryVersion = '4.0.0';

    private string $kendoVersion = '2025.4.1321';

    private string $kendoTheme = 'default-v2';

    /** @var array<int, array{name:string,content:string}> */
    private array $metaTags = [];

    /** @var array<int, array{httpEquiv:string,content:string}> */
    private array $httpEquivMetaTags = [];

    public static function defaults(): self
    {
        return (new self())
            ->addMeta('viewport', 'width=device-width, initial-scale=1.0')
            ->addMeta('format-detection', 'telephone=no')
            ->addMeta('mobile-web-app-capable', 'yes');
    }

    public function jqueryVersion(string $version): self
    {
        $this->jqueryVersion = $version;

        return $this;
    }

    public function kendoVersion(string $version): self
    {
        $this->kendoVersion = $version;

        return $this;
    }

    public function kendoTheme(string $theme): self
    {
        $this->kendoTheme = $theme;

        return $this;
    }

    public function addMeta(string $name, string $content): self
    {
        $this->metaTags[] = ['name' => $name, 'content' => $content];

        return $this;
    }

    public function addHttpEquivMeta(string $httpEquiv, string $content): self
    {
        $this->httpEquivMetaTags[] = ['httpEquiv' => $httpEquiv, 'content' => $content];

        return $this;
    }

    public function renderHeadTags(): string
    {
        $parts = [];
        $parts[] = '<meta charset="UTF-8">';

        foreach ($this->metaTags as $metaTag) {
            $parts[] = sprintf(
                '<meta name="%s" content="%s">',
                htmlspecialchars($metaTag['name'], ENT_QUOTES, 'UTF-8'),
                htmlspecialchars($metaTag['content'], ENT_QUOTES, 'UTF-8')
            );
        }

        foreach ($this->httpEquivMetaTags as $metaTag) {
            $parts[] = sprintf(
                '<meta http-equiv="%s" content="%s">',
                htmlspecialchars($metaTag['httpEquiv'], ENT_QUOTES, 'UTF-8'),
                htmlspecialchars($metaTag['content'], ENT_QUOTES, 'UTF-8')
            );
        }

        $parts[] = sprintf(
            '<link rel="stylesheet" href="https://kendo.cdn.telerik.com/%s/styles/kendo.%s.min.css" media="all">',
            rawurlencode($this->kendoVersion),
            rawurlencode($this->kendoTheme)
        );
        $parts[] = sprintf(
            '<script src="https://code.jquery.com/jquery-%s.min.js"></script>',
            rawurlencode($this->jqueryVersion)
        );
        $parts[] = sprintf(
            '<script src="https://kendo.cdn.telerik.com/%s/js/kendo.all.min.js"></script>',
            rawurlencode($this->kendoVersion)
        );

        return implode(PHP_EOL . '    ', $parts) . PHP_EOL;
    }
}
