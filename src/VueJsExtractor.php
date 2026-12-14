<?php

namespace Printful\GettextCms;

use DOMDocument;
use Gettext\Extractors\VueJs;

/**
 * VueJs extractor that keeps line numbers on the parsed template.
 *
 * Since libxml2 2.11 the HTML parser records line numbers only when parser options are set, and
 * DOMDocument::loadHTML() called without options sets none, so every node reports line 0.
 * VueJs groups bound attribute expressions (:title="__('...')") by line, so it then drops all of them.
 */
class VueJsExtractor extends VueJs
{
    /**
     * @inheritDoc
     */
    protected static function convertHtmlToDom($html): DOMDocument
    {
        $dom = new DOMDocument();

        libxml_use_internal_errors(true);

        // The encoding declaration makes DOMDocument read the template as UTF-8
        $dom->loadHTML('<?xml encoding="utf-8"?>' . $html, LIBXML_BIGLINES);

        libxml_clear_errors();

        return $dom;
    }
}
