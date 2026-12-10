<?php

namespace nonini\OpenRpc;

use JsonSerializable;
use stdClass;

/**
 * A simple object to allow referencing other components in the specification,
 * internally and externally.
 *
 * The Reference Object is defined by JSON Schema and follows the same structure,
 * behavior and rules.
 */
class Reference implements JsonSerializable
{
    /** @var string REQUIRED. The reference string */
    public string $ref;

    public function __construct(string $ref)
    {
        $this->ref = $ref;
    }

    public function jsonSerialize(): stdClass
    {
        return (object) ['$ref' => $this->ref];
    }
}
