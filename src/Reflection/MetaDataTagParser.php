<?php

namespace nonini\OpenRpc\Reflection;

class MetaDataTagParser
{
    protected const DEFAULT_TAG_TYPE = Tag::class;

    protected const SPECIAL_TAGS = [
        'param'  => ParamTag::class,
        'throws' => ThrowsTag::class,
        'return' => ReturnTag::class,
    ];

    protected string $tagType;
    protected string $string;

    public function __construct(string $tagType, string $string)
    {
        $this->tagType = $tagType;
        $this->string = $string;
    }

    public function getTag(): Tag
    {
        $type = $this->getTagType();
        $tags = static::SPECIAL_TAGS;
        if (isset($tags[$type])) {
            $class = self::SPECIAL_TAGS[$type];
        } else {
            $class = self::DEFAULT_TAG_TYPE;
        }

        return new $class($type, $this->getString());
    }

    public function getTagType(): string
    {
        return $this->tagType;
    }

    public function getString(): string
    {
        return $this->string;
    }

    public function appendValueString(string $string): self
    {
        $this->string .= $string;

        return $this;
    }
}
