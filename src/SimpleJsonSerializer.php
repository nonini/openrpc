<?php

namespace nonini\OpenRpc;

use stdClass;

trait SimpleJsonSerializer
{
    public function jsonSerialize(): stdClass
    {
        return (object) array_filter(get_object_vars($this), function ($value) {
            return $value !== null;
        });
    }
}
