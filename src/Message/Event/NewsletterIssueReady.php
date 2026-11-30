<?php

declare(strict_types=1);

namespace Alumateria\Contracts\Message\Event;

/**
 * One copy of a newsletter is ready to be mailed to one address. The
 * content is the shop's own text in newsletter markup, the token lets the
 * reader leave the list from the mail. A test copy goes to the shop's
 * staff before the real mailing.
 */
final class NewsletterIssueReady
{
    public function __construct(
        public int $campaignId,
        public string $email,
        public string $subject,
        public string $content,
        public string $unsubscribeToken,
        public bool $test,
        public string $correlationId,
        public ?string $tenantId = null,
    ) {
    }
}
