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
use Gs2Cdk\GlobalCounter\Model\Options\CounterOptions;

class Counter {
    private string $counterName;
    private int $season;
    private int $value;
    private int $shardCount;
    private int $maxShardCount;
    private float $writeRate;
    private ?string $targetId = null;
    private ?array $seenShardValues = null;
    private ?int $aggregatedAt = null;
    private ?int $aggregatingUntil = null;
    private ?int $revision = null;

    public function __construct(
        string $counterName,
        int $season,
        int $value,
        int $shardCount,
        int $maxShardCount,
        float $writeRate,
        ?CounterOptions $options = null,
    ) {
        $this->counterName = $counterName;
        $this->season = $season;
        $this->value = $value;
        $this->shardCount = $shardCount;
        $this->maxShardCount = $maxShardCount;
        $this->writeRate = $writeRate;
        $this->targetId = $options?->targetId ?? null;
        $this->seenShardValues = $options?->seenShardValues ?? null;
        $this->aggregatedAt = $options?->aggregatedAt ?? null;
        $this->aggregatingUntil = $options?->aggregatingUntil ?? null;
        $this->revision = $options?->revision ?? null;
    }

    public function properties(
    ): array {
        $properties = [];

        if ($this->counterName != null) {
            $properties["counterName"] = $this->counterName;
        }
        if ($this->targetId != null) {
            $properties["targetId"] = $this->targetId;
        }
        if ($this->season != null) {
            $properties["season"] = $this->season;
        }
        if ($this->value != null) {
            $properties["value"] = $this->value;
        }
        if ($this->shardCount != null) {
            $properties["shardCount"] = $this->shardCount;
        }
        if ($this->maxShardCount != null) {
            $properties["maxShardCount"] = $this->maxShardCount;
        }
        if ($this->seenShardValues != null) {
            $properties["seenShardValues"] = $this->seenShardValues;
        }
        if ($this->writeRate != null) {
            $properties["writeRate"] = $this->writeRate;
        }
        if ($this->aggregatedAt != null) {
            $properties["aggregatedAt"] = $this->aggregatedAt;
        }
        if ($this->aggregatingUntil != null) {
            $properties["aggregatingUntil"] = $this->aggregatingUntil;
        }

        return $properties;
    }
}
