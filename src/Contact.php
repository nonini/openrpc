<?php

namespace nonini\OpenRpc;

use JsonSerializable;

/**
 * Contact information for the exposed API
 */
class Contact implements JsonSerializable
{
    use SimpleJsonSerializer;

    /**
     * The identifying name of the contact person/organization
     */
    public ?string $name;

    /**
     * The URL pointing to the contact information. MUST be in the format of a
     * URL.
     */
    public ?string $url;

    /**
     * The email address of the contact person/organization. MUST be in the
     * format of an email address.
     */
    public ?string $email;

    public function __construct(?string $name = null, ?string $url = null, ?string $email = null)
    {
        $this->name = $name;
        $this->url = $url;
        $this->email = $email;
    }
}
