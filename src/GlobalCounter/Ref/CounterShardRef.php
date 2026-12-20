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
namespace Gs2Cdk\GlobalCounter\Ref;

use Gs2Cdk\Core\Func\GetAttr;
use Gs2Cdk\Core\Func\Join;

class CounterShardRef {
    private string $namespaceName;
    private string $counterName;
    private string $targetId;
    private int $season;
    private int $generation;
    private int $shardIndex;

    public function __construct(
        string $namespaceName,
        string $counterName,
        string $targetId,
        int $season,
        int $generation,
        int $shardIndex,
    ) {
        $this->namespaceName = $namespaceName;
        $this->counterName = $counterName;
        $this->targetId = $targetId;
        $this->season = $season;
        $this->generation = $generation;
        $this->shardIndex = $shardIndex;
    }

    public function grn(
    ): string {
        return (new Join(
            ":",
            [
                "grn",
                "gs2",
                GetAttr::region(
                )->str(
                ),
                GetAttr::ownerId(
                )->str(
                ),
                "globalCounter",
                $this->namespaceName,
                "counter",
                $this->counterName,
                $this->targetId,
                $this->season,
                "shard",
                $this->generation,
                $this->shardIndex,
            ],
        ))->str(
        );
    }
}
