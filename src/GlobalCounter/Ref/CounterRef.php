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
use Gs2Cdk\GlobalCounter\Ref\CounterShardRef;
use Gs2Cdk\GlobalCounter\StampSheet\VerifyCounterValueByUserId;

class CounterRef {
    private string $namespaceName;
    private string $counterName;
    private string $targetId;
    private int $season;

    public function __construct(
        string $namespaceName,
        string $counterName,
        string $targetId,
        int $season,
    ) {
        $this->namespaceName = $namespaceName;
        $this->counterName = $counterName;
        $this->targetId = $targetId;
        $this->season = $season;
    }

    public function verifyCounterValue(
        string $verifyType,
        int $value,
        bool $multiplyValueSpecifyingQuantity,
        ?string $userId = "#{userId}",
    ): VerifyCounterValueByUserId {
        return (new VerifyCounterValueByUserId(
            $this->namespaceName,
            $this->counterName,
            $verifyType,
            $value,
            $multiplyValueSpecifyingQuantity,
            $userId,
        ));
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
            ],
        ))->str(
        );
    }
}
