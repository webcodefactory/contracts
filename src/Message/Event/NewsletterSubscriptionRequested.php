<?php

declare(strict_types=1);

namespace Alumateria\Contracts\Message\Event;

/**
 * Somebody typed an address into the shop's newsletter form. The address
 * joins the list only after its owner follows the link built from the
 * token, so the mail asking for that is the next step.
 */
final class NewsletterSubscriptionRequested
{
    public function __construct(
        public string $email,
        public string $confirmationToken,
        public \DateTimeImmutable $expiresAt,
        public \DateTimeImmutable $requestedAt,
        public string $correlationId,
        public ?string $tenantId = null,
    ) {
    }
}
