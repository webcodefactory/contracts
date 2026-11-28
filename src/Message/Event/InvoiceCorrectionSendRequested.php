<?php

declare(strict_types=1);

namespace Alumateria\Contracts\Message\Event;

/**
 * The shop asked for a correcting invoice to be e-mailed to the customer
 * of its order, with the document attached.
 */
final class InvoiceCorrectionSendRequested
{
    public function __construct(
        public string $invoiceId,
        public string $orderId,
        public \DateTimeImmutable $requestedAt,
        public string $correlationId,
        public ?string $tenantId = null,
    ) {
    }
}
