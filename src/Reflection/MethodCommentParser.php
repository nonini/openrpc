<?php

namespace nonini\OpenRpc\Reflection;

use RuntimeException;

use function explode;
use function implode;
use function preg_match;
use function preg_replace;
use function substr;
use function trim;

class MethodCommentParser
{
    private const REGEXP_START_OF_COMMENT   = '~^\s*/\*\*\n~s';
    private const REGEXP_COMMENT_LINE_START = '~^\s*\*\s?~';
    private const REGEXP_END_OF_COMMENT     = '~\n\s*\*/\s*~s';
    private const REGEXP_TAG_TYPE_VALUE     = '/^@([A-z0-9]+)\s+(.+?)$/';

    protected MetaDataMethod $meta;
    protected MetaDataTagSet $tags;
    protected ?MetaDataTagParser $currentTag = null;

    /** @var string[] */
    protected array $paragraphs = [];
    protected ?string $currentParagraph = null;

    protected function __construct(MetaDataMethod $meta)
    {
        $this->meta = $meta;
        $this->tags = new MetaDataTagSet();
    }

    public function getTitle(): ?string
    {
        return $this->meta->title;
    }

    /**
     * @return MetaDataParameter[]
     */
    public function getParams(): array
    {
        return $this->getTags()->getParams();
    }

    public function getResultType(): ?string
    {
        return $this->getTags()->getReturnType();
    }

    public function getDescription(): string
    {
        return implode("\n", $this->paragraphs);
    }

    public function getTags(): MetaDataTagSet
    {
        return $this->tags;
    }

    protected function parseLine(string $line): void
    {
        // Strip * at line start
        $line = preg_replace(self::REGEXP_COMMENT_LINE_START, '', $line);
        if (! is_string($line)) {
            throw new RuntimeException("Invalid comment line: $line");
        }
        $line = trim($line);
        if (preg_match(self::REGEXP_TAG_TYPE_VALUE, $line, $match)) {
            $this->finishCurrentObjects();
            $this->currentTag = new MetaDataTagParser($match[1], $match[2]);
            return;
        }

        if ($this->currentTag) {
            $this->currentTag->appendValueString($line);
            return;
        }

        $this->finishCurrentTag();
        $this->appendToParagraph($line);
    }

    protected function appendToParagraph(string $line): void
    {
        if (trim($line) === '') {
            $this->finishCurrentLine();
            return;
        }

        if ($this->currentParagraph === null) {
            $this->currentParagraph = & $this->paragraphs[];
            $this->currentParagraph = $line;
        } else {
            if (substr($line, 0, 2) === '  ') {
                $this->currentParagraph .= "\n" . $line;
            } else {
                $this->currentParagraph .= ' ' . $line;
            }
        }
    }

    protected function finishCurrentObjects(): void
    {
        $this->finishCurrentTag();
        $this->finishCurrentLine();
    }

    protected function finishCurrentTag(): void
    {
        if ($this->currentTag) {
            $this->tags->add($this->currentTag->getTag());
            $this->currentTag = null;
        }
    }

    protected function finishCurrentLine(): void
    {
        if ($this->currentParagraph !== null) {
            unset($this->currentParagraph);
            $this->currentParagraph = null;
        }
    }

    protected function parse(string $plain): void
    {
        foreach (explode("\n", $plain) as $line) {
            $this->parseLine($line);
        }
        $this->finishCurrentObjects();
    }

    public static function parseMethod(string $methodName, string $methodType, string $raw): MetaDataMethod
    {
        $meta = new MetaDataMethod($methodName, $methodType);
        $self = new MethodCommentParser($meta);
        $plain = $raw;
        static::stripStartOfComment($plain);
        static::stripEndOfComment($plain);
        $self->parse($plain);
        $meta->addParsed($self);

        return $meta;
    }

    /**
     * Removes comment start -> /**
     */
    protected static function stripStartOfComment(string &$string): void
    {
        $string = preg_replace(self::REGEXP_START_OF_COMMENT, '', $string);
    }

    /**
     * Removes comment end ->  * /
     */
    protected static function stripEndOfComment(string &$string): void
    {
        $string = preg_replace(self::REGEXP_END_OF_COMMENT, "\n", $string);
    }
}
