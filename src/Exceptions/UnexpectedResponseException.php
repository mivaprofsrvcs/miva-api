<?php

/*
 *
 * Miva Merchant
 *
 * This file and the source codes contained herein are the property of
 * Miva, Inc. Use of this file is restricted to the specific terms and
 * conditions in the License Agreement associated with this file. Distribution
 * of this file or portions of this file for uses not covered by the License
 * Agreement is not allowed without a written agreement signed by an officer of
 * Miva, Inc.
 *
 * Copyright 1998-2025 Miva, Inc. All rights reserved.
 * https://www.miva.com
 *
 */

declare(strict_types=1);

namespace pdeans\Miva\Api\Exceptions;

use Throwable;

class UnexpectedResponseException extends JsonSerializeException
{
    /**
     * Create a new unexpected response exception instance.
     */
    public function __construct(
        string $message,
        protected int $statusCode = 0,
        protected string $contentType = '',
        ?Throwable $previous = null
    ) {
        parent::__construct($message, 0, $previous);
    }

    /**
     * Get the HTTP status code of the response.
     */
    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    /**
     * Get the Content-Type header of the response.
     */
    public function getContentType(): string
    {
        return $this->contentType;
    }
}
