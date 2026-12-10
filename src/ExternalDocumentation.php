<?php

namespace nonini\OpenRpc;

use JsonSerializable;

/**
 * Allows referencing an external resource for extended documentation
 */
class ExternalDocumentation implements JsonSerializable
{
    use SimpleJsonSerializer;

    /**
     * REQUIRED. The URL for the target documentation. Value MUST be in the
     * format of a URL.
     */
    public string $url;

    /**
     * A verbose explanation of the target documentation. GitHub Flavored Markdown
     * syntax MAY be used for rich text representation.
     */
    public ?string $description;

    public function __construct(string $url)
    {
        $this->url = $url;
    }
}
