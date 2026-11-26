<?php

function article_body(string $html): array
{
    $document = new DOMDocument('1.0', 'UTF-8');
    $document->loadHTML('<?xml encoding="UTF-8"><html><body>' . $html . '</body></html>',
        LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
    $body = $document->getElementsByTagName('body')->item(0);
    $out = new DOMDocument('1.0', 'UTF-8');
    $root = $out->appendChild($out->createElement('div'));
    $toc = [];
    foreach ($body->childNodes as $child) {
        copy_content_node($child, $root, $out, $toc, true);
    }
    $safe = '';
    foreach ($root->childNodes as $child) {
        $safe .= $out->saveHTML($child);
    }
    return [$safe, $toc];
}

function copy_content_node(DOMNode $node, DOMNode $parent, DOMDocument $out, array &$toc, bool $includeHeadings): void
{
    if ($node instanceof DOMText) {
        $parent->appendChild($out->createTextNode($node->nodeValue));
        return;
    }
    if (!$node instanceof DOMElement) {
        return;
    }
    $tag = $node->tagName;
    $allowed = ['p','h2','h3','h4','ul','ol','li','strong','em','b','i','a','blockquote','br',
        'table','thead','tbody','tr','th','td','caption','hr','div','span','code','pre'];
    if (!in_array($tag, $allowed, true)) {
        return;
    }
    $element = $parent->appendChild($out->createElement($tag));
    if ($tag === 'a' && http_link($node->getAttribute('href'))) {
        $element->setAttribute('href', $node->getAttribute('href'));
        $element->setAttribute('rel', 'noopener');
    }
    if ($includeHeadings && in_array($tag, ['h2','h3','h4'], true)) {
        $label = trim($node->textContent);
        if ($label !== '') {
            $id = 'muc-' . (count($toc) + 1);
            $element->setAttribute('id', $id);
            $toc[] = [$id, $label, $tag];
        }
        $includeHeadings = false;
    }
    foreach ($node->childNodes as $child) {
        copy_content_node($child, $element, $out, $toc, $includeHeadings);
    }
}
