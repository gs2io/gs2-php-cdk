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
namespace Gs2Cdk\Version\Model;
use Gs2Cdk\Version\Model\Options\MaintenanceModelOptions;

class MaintenanceModel {
    private string $name;
    private string $scheduleEventId;
    private ?string $metadata = null;
    private ?string $denySecurityPolicyId = null;
    private ?array $allowUserIds = null;

    public function __construct(
        string $name,
        string $scheduleEventId,
        ?MaintenanceModelOptions $options = null,
    ) {
        $this->name = $name;
        $this->scheduleEventId = $scheduleEventId;
        $this->metadata = $options?->metadata ?? null;
        $this->denySecurityPolicyId = $options?->denySecurityPolicyId ?? null;
        $this->allowUserIds = $options?->allowUserIds ?? null;
    }

    public function properties(
    ): array {
        $properties = [];

        if ($this->name != null) {
            $properties["name"] = $this->name;
        }
        if ($this->metadata != null) {
            $properties["metadata"] = $this->metadata;
        }
        if ($this->scheduleEventId != null) {
            $properties["scheduleEventId"] = $this->scheduleEventId;
        }
        if ($this->denySecurityPolicyId != null) {
            $properties["denySecurityPolicyId"] = $this->denySecurityPolicyId;
        }
        if ($this->allowUserIds != null) {
            $properties["allowUserIds"] = $this->allowUserIds;
        }

        return $properties;
    }
}
