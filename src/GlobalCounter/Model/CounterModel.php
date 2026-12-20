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
namespace Gs2Cdk\GlobalCounter\Model;
use Gs2Cdk\Core\Model\AcquireAction;
use Gs2Cdk\GlobalCounter\Model\CounterReward;
use Gs2Cdk\GlobalCounter\Model\Options\CounterModelOptions;

class CounterModel {
    private string $name;
    private int $minimumShardCount;
    private ?string $metadata = null;
    private ?int $perUserLimit = null;
    private ?string $scheduleEventId = null;
    private ?array $rewards = null;

    public function __construct(
        string $name,
        int $minimumShardCount,
        ?CounterModelOptions $options = null,
    ) {
        $this->name = $name;
        $this->minimumShardCount = $minimumShardCount;
        $this->metadata = $options?->metadata ?? null;
        $this->perUserLimit = $options?->perUserLimit ?? null;
        $this->scheduleEventId = $options?->scheduleEventId ?? null;
        $this->rewards = $options?->rewards ?? null;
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
        if ($this->perUserLimit != null) {
            $properties["perUserLimit"] = $this->perUserLimit;
        }
        if ($this->scheduleEventId != null) {
            $properties["scheduleEventId"] = $this->scheduleEventId;
        }
        if ($this->minimumShardCount != null) {
            $properties["minimumShardCount"] = $this->minimumShardCount;
        }
        if ($this->rewards != null) {
            $properties["rewards"] = array_map(
                function ($v) {
                    return $v->properties(
                    );
                },
                $this->rewards
            );
        }

        return $properties;
    }
}
