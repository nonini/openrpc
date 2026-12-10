<?php

namespace nonini\OpenRpc\Reflection;

use RuntimeException;

class TypeDescriptionTag extends Tag
{
    public ?string $dataType = null;
    public ?string $description = null;

    protected function parseTagValue(string $tagValue): void
    {
        if (empty($tagValue)) {
            return;
        }
        $parts = preg_split('/(\s+)/u', trim($tagValue), 2, PREG_SPLIT_DELIM_CAPTURE);
        if ($parts === false) {
            throw new RuntimeException("Invalid tagValue: $tagValue");
        }

        $this->dataType = array_shift($parts);
        array_shift($parts);

        if (empty($parts)) {
            return;
        }

        $this->description = implode($parts);
    }
}
