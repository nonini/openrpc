<?php

namespace nonini\OpenRpc\Reflection;

class MetaDataParameter
{
    public string $name;
    public string $type;
    public ?string $description;

    public function __construct(string $name, string $type, ?string $description = null)
    {
        $this->name = $name;
        $this->type = $type;
        $this->description = $description;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }
}
