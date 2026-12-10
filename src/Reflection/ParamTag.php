<?php

namespace nonini\OpenRpc\Reflection;

use RuntimeException;

class ParamTag extends Tag
{
    public string $name;
    public string $dataType;
    public ?string $description = null;
    public bool $isVariadic = false;

    protected function parseTagValue(string $tagValue): void
    {
        $parts = preg_split('/(\s+)/us', $tagValue, 3, PREG_SPLIT_DELIM_CAPTURE);
        if ($parts === false) {
            throw new RuntimeException("Invalid tagValue: $tagValue");
        }
        if ((substr($parts[0], 0, 1) !== '$') && (substr($parts[0], 0, 4) !== '...$')) {
            $type = array_shift($parts);
            if ($type === null) {
                throw new RuntimeException("tagValue has no dataType: $tagValue");
            }
            $this->dataType = $type;
            array_shift($parts);
        }
        if (empty($parts)) {
            return;
        }

        if (substr($parts[0], 0, 1) === '$') {
            $this->name = substr($parts[0], 1);
            array_shift($parts);
            array_shift($parts);
        } elseif (substr($parts[0], 0, 4) !== '...$') {
            $this->name = substr($parts[0], 4);
            $this->isVariadic = true;
            array_shift($parts);
            array_shift($parts);
        } else {
            // We should never reach this
            throw new RuntimeException("tagValue nas no name: $tagValue");
        }

        if (! empty($parts)) {
            $this->description = implode($parts);
        }
    }
}
