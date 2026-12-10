<?php

namespace nonini\OpenRpc\Reflection;

class Tag
{
    public string $tagType;
    public string $tagValue;

    public function __construct(string $tagType, string $tagValue)
    {
        $this->tagType = $tagType;
        $this->setTagValue($tagValue);
        $this->parseTagValue(trim($tagValue));
    }

    public function setTagValue(string $value): self
    {
        $this->tagValue = $value;

        return $this;
    }

    /**
     * Parse Tag value into Tag-specific properties
     *
     * Override this method for specific tag types
     */
    protected function parseTagValue(string $tagValue): void
    {
    }
}
