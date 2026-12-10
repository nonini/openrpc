<?php

namespace nonini\OpenRpc\Reflection;

use InvalidArgumentException;
use ReflectionClass;
use ReflectionException;

use function lcfirst;
use function preg_match;

class MetaDataClass
{
    /** @var MetaDataMethod[] */
    public array $methods = [];

    public ?string $error;

    /**
     * @param class-string $class
     * @throws ReflectionException
     */
    public static function analyze(string $class): MetaDataClass
    {
        $info = new MetaDataClass();

        $ref = new ReflectionClass($class);

        foreach ($ref->getMethods() as $method) {
            $methodName = $method->getName();
            if (! preg_match('/^(.+)(Request|Notification)$/', $methodName, $match)) {
                continue;
            }

            $comment = $method->getDocComment();
            if ($comment === false) {
                $comment = '';
            }
            $info->addMethod(MethodCommentParser::parseMethod(
                $match[1],
                lcfirst($match[2]),
                $comment
            ));
        }

        return $info;
    }

    public function addMethod(MetaDataMethod $method): void
    {
        $name = $method->name;
        if (isset($this->methods[$name])) {
            throw new InvalidArgumentException("Cannot add method '$name' twice");
        }

        $this->methods[$name] = $method;
    }

    /**
     * @return MetaDataMethod[]
     */
    public function getMethods(): array
    {
        return $this->methods;
    }

    public function getMethod(string $name): MetaDataMethod
    {
        if (isset($this->methods[$name])) {
            return $this->methods[$name];
        }

        throw new InvalidArgumentException("There is no '$name' method");
    }
}
