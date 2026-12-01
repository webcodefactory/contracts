<?php

declare(strict_types=1);

namespace Alumateria\Contracts\Message\Event;

/**
 * A customer account waits for proof that its e-mail address belongs to the
 * person who registered it: the link goes to that address. Carries the RAW
 * one-time token - client-api stores only its hash.
 */
final class ClientEmailConfirmationRequested
{
    public function __construct(
        public string $clientId,
        public string $email,
        public string $name,
        public string $confirmToken,
        public \DateTimeImmutable $expiresAt,
        public \DateTimeImmutable $requestedAt,
        public string $correlationId,
        public ?string $tenantId = null,
    ) {
    }
}
