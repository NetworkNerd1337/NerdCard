<?php

declare(strict_types=1);

namespace NerdCard;

/**
 * A digital business card owned by a user.
 *
 * Starter domain model. Each card holds a title, an optional default flag,
 * and contact information. Persistence (MySQL) and the subfolder card views
 * are implemented in later issues.
 */
class Card
{
    public function __construct(
        public readonly string $title,
        public readonly array $contact = [],
        public readonly bool $isDefault = false,
        public readonly ?string $id = null
    ) {}

    public function withDefaults(array $contact): self
    {
        return new self(
            title: $this->title,
            contact: array_merge([
                'name' => '',
                'email' => '',
                'phone' => '',
                'address' => '',
                'website' => '',
                'qr_link' => '',
            ], $contact),
            isDefault: $this->isDefault,
            id: $this->id,
        );
    }
}
