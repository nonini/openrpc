<?php

namespace nonini\OpenRpc\Reflection;

use InvalidArgumentException;

class MetaDataMethod
{
    public string $name;

    /** @var string Either 'request' or 'notification' */
    public string $requestType;
    public ?string $title = null;
    public string $description;
    public ?string $resultType;

    /** @var MetaDataParameter[] */
    public array $parameters = [];

    public function __construct(string $name, string $requestType)
    {
        $this->name = $name;
        $this->requestType = $requestType;
    }

    public function addParsed(MethodCommentParser $parser): self
    {
        $this->resultType = $parser->getResultType();
        $this->parameters = $parser->getParams();
        $this->title = $parser->getTitle();
        $this->description = $parser->getDescription();

        return $this;
    }

    public function addParameter(MetaDataParameter $parameter): void
    {
        $this->parameters[$parameter->getName()] = $parameter;
    }

    public function getParameter(string $name): MetaDataParameter
    {
        if (isset($this->parameters[$name])) {
            return $this->parameters[$name];
        }

        throw new InvalidArgumentException("There is no '$name' parameter" . print_r($this->parameters, true));
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getRequestType(): string
    {
        return $this->requestType;
    }

    public function getResultType(): string
    {
        return $this->resultType ?: 'void';
    }

    /**
     * @return MetaDataParameter[]
     */
    public function getParameters(): array
    {
        return $this->parameters;
    }

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function getDescription(): string
    {
        return $this->description;
    }
}
