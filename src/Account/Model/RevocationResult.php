<?php
/*
 * Copyright 2016- Game Server Services, Inc. or its affiliates. All Rights
 * Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License").
 * You may not use this file except in compliance with the License.
 * A copy of the License is located at
 *
 *  http://www.apache.org/licenses/LICENSE-2.0
 *
 * or in the "license" file accompanying this file. This file is distributed
 * on an "AS IS" BASIS, WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either
 * express or implied. See the License for the specific language governing
 * permissions and limitations under the License.
 */
namespace Gs2Cdk\Account\Model;
use Gs2Cdk\Account\Model\Options\RevocationResultOptions;
use Gs2Cdk\Account\Model\Enums\RevocationResultTrigger;
use Gs2Cdk\Account\Model\Enums\RevocationResultStatus;

class RevocationResult {
    private string $scheduleKey;
    private string $userId;
    private int $type;
    private RevocationResultTrigger $trigger;
    private RevocationResultStatus $status;
    private int $attempts;
    private int $requestedAt;
    private ?string $reason = null;
    private ?int $revision = null;

    public function __construct(
        string $scheduleKey,
        string $userId,
        int $type,
        RevocationResultTrigger $trigger,
        RevocationResultStatus $status,
        int $attempts,
        int $requestedAt,
        ?RevocationResultOptions $options = null,
    ) {
        $this->scheduleKey = $scheduleKey;
        $this->userId = $userId;
        $this->type = $type;
        $this->trigger = $trigger;
        $this->status = $status;
        $this->attempts = $attempts;
        $this->requestedAt = $requestedAt;
        $this->reason = $options?->reason ?? null;
        $this->revision = $options?->revision ?? null;
    }

    public function properties(
    ): array {
        $properties = [];

        if ($this->scheduleKey != null) {
            $properties["scheduleKey"] = $this->scheduleKey;
        }
        if ($this->userId != null) {
            $properties["userId"] = $this->userId;
        }
        if ($this->type != null) {
            $properties["type"] = $this->type;
        }
        if ($this->trigger != null) {
            $properties["trigger"] = $this->trigger?->toString(
            );
        }
        if ($this->status != null) {
            $properties["status"] = $this->status?->toString(
            );
        }
        if ($this->reason != null) {
            $properties["reason"] = $this->reason;
        }
        if ($this->attempts != null) {
            $properties["attempts"] = $this->attempts;
        }
        if ($this->requestedAt != null) {
            $properties["requestedAt"] = $this->requestedAt;
        }

        return $properties;
    }
}
