<?php

namespace nonini\OpenRpc;

use JsonSerializable;

/**
 * Describes the interface for the given method name. The method name is used
 * as the method field of the JSON-RPC body. It therefore MUST be unique.
 */
class Method implements JsonSerializable
{
    use SimpleJsonSerializer;

    /**
     * REQUIRED. The canonical name for the method. The name MUST be unique
     * within the methods array.
     */
    public string $name;

    /**
     * A list of tags for API documentation control. Tags can be used for
     * logical grouping of methods by resources or any other qualifier.
     *
     * @var array<TagObject|Reference>|null
     */
    public ?array $tags = null;

    /**
     * A short summary of what the method does
     */
    public ?string $summary = null;

    /**
     * A verbose explanation of the method behavior. GitHub Flavored Markdown
     * syntax MAY be used for rich text representation.
     */
    public ?string $description;

    /**
     * Additional external documentation for this method
     */
    public ?ExternalDocumentation $externalDocs = null;

    /**
     * REQUIRED. A list of parameters that are applicable for this method. The
     * list MUST NOT include duplicated parameters and therefore require name
     * to be unique. The list can use the Reference Object to link to parameters
     * that are defined by the Content Descriptor Object. All optional params
     * (content descriptor objects with “required”: false) MUST be positioned
     * after all required params in the list.
     *
     * @var array<ContentDescriptor|Reference>
     */
    public array $params = [];

    /**
     * REQUIRED. The description of the result returned by the method. It MUST
     * be a Content Descriptor.
     *
     * @var ContentDescriptor|Reference
     */
    public $result;

    /**
     * Declares this method to be deprecated. Consumers SHOULD refrain from
     * usage of the declared method. Default value is false.
     */
    public ?bool $deprecated = null;

    /**
     * An alternative servers array to service this method. If an alternative
     * servers array is specified at the Root level, it will be overridden by
     * this value.
     *
     * @var Server[]|null
     */
    public ?array $servers = null;

    /**
     * A list of custom application defined errors that MAY be returned. The
     * Errors MUST have unique error codes.
     *
     * @var array<Error|Reference>|null
     */
    public ?array $errors = null;

    /**
     * A list of possible links from this method call
     *
     * @var array<Link|Reference>|null
     */
    public ?array $links = null;

    /**
     * The expected format of the parameters. As per the JSON-RPC 2.0 specification,
     * the params of a JSON-RPC request object may be an array, object, or either
     * (represented as by-position, by-name, and either respectively). When a method
     * has a paramStructure value of by-name, callers of the method MUST send a
     * JSON-RPC request object whose params field is an object. Further, the key
     * names of the params object MUST be the same as the contentDescriptor.names
     * for the given method. Defaults to "either".
     *
     * @var string "by-name" | "by-position" | "either"
     */
    public string $paramStructure;

    /**
     * Array of Example Pairing Object where each example includes a valid
     * params-to-result Content Descriptor pairing.
     *
     * @var ExamplePairing[]|null
     */
    public ?array $examples = null;

    public function __construct(string $name)
    {
        $this->name = $name;
    }
}
