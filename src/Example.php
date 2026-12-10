<?php

namespace nonini\OpenRpc;

use JsonSerializable;

/**
 * The Example object is an object the defines an example that is intended to
 * match a given Content Descriptor Schema. If the Content Descriptor Schema
 * includes examples, the value from this Example Object supersedes the value
 * of the schema example.
 *
 * In all cases, the example vaJsonSerializablelue is expected to be compatible with the type
 * schema of its associated value. Tooling implementations MAY choose to
 * validate compatibility automatically, and reject the example value(s) if
 * incompatible.
 */
class Example implements JsonSerializable
{
    use SimpleJsonSerializer;

    /** @var string|null Name for the example pairing */
    public ?string $name = null;

    /** @var string|null A verbose explanation of the example pairing */
    public ?string $summary = null;

    /** @var string|null Short description for the example pairing */
    public ?string $description = null;

    /** @var array<Example|Reference> Example parameters */
    public array $params = [];

    /** @var Example|Reference|null Example result */
    public $result = null;
}
