<?php

namespace nonini\OpenRpc;

use JsonSerializable;

/**
 * The example Pairing object consists of a set of example params and result.
 * The result is what you can expect from the JSON-RPC service given the exact
 * params.
 */
class ExamplePairing implements JsonSerializable
{
    use SimpleJsonSerializer;

    /** @var string Name for the example pairing */
    public string $name;

    /** @var string|null A verbose explanation of the example pairing */
    public ?string $summary;

    /** @var string|null Short description for the example pairing */
    public ?string $description;

    /** @var array<Example|Reference> Example parameters */
    public array $params = [];

    /** @var Example|Reference Example result */
    public $result;
}
