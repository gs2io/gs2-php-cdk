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
use Gs2Cdk\GlobalCounter\Ref\CounterModelRef;
use Gs2Cdk\GlobalCounter\Ref\CounterRef;
use Gs2Cdk\GlobalCounter\Ref\MasterDataObjectRef;
use Gs2Cdk\GlobalCounter\StampSheet\IncreaseByUserId;
use Gs2Cdk\GlobalCounter\StampSheet\CountUpByUserId;
use Gs2Cdk\GlobalCounter\StampSheet\DecreaseByUserId;
use Gs2Cdk\GlobalCounter\StampSheet\MarkReceivedByUserId;
use Gs2Cdk\GlobalCounter\StampSheet\VerifyCounterValueByUserId;
use Gs2Cdk\GlobalCounter\StampSheet\VerifyContributionByUserId;

class NamespaceRef {
    private string $namespaceName;

    public function __construct(
        string $namespaceName,
    ) {
        $this->namespaceName = $namespaceName;
    }

    public function counterModel(
        string $counterName,
    ): CounterModelRef {
        return (new CounterModelRef(
            $this->namespaceName,
            $counterName,
        ));
    }

    public function increase(
        string $counterName,
        int $value,
        ?string $targetId = null,
        ?string $userId = "#{userId}",
    ): IncreaseByUserId {
        return (new IncreaseByUserId(
            $this->namespaceName,
            $counterName,
            $value,
            $targetId,
            $userId,
        ));
    }

    public function countUp(
        string $counterName,
        int $countUpValue,
        ?string $targetId = null,
        ?string $userId = "#{userId}",
    ): CountUpByUserId {
        return (new CountUpByUserId(
            $this->namespaceName,
            $counterName,
            $countUpValue,
            $targetId,
            $userId,
        ));
    }

    public function decrease(
        string $counterName,
        int $value,
        ?string $targetId = null,
        ?string $userId = "#{userId}",
    ): DecreaseByUserId {
        return (new DecreaseByUserId(
            $this->namespaceName,
            $counterName,
            $value,
            $targetId,
            $userId,
        ));
    }

    public function markReceived(
        string $counterName,
        int $season,
        int $threshold,
        ?string $targetId = null,
        ?string $userId = "#{userId}",
    ): MarkReceivedByUserId {
        return (new MarkReceivedByUserId(
            $this->namespaceName,
            $counterName,
            $season,
            $threshold,
            $targetId,
            $userId,
        ));
    }

    public function verifyCounterValue(
        string $counterName,
        string $verifyType,
        int $value,
        bool $multiplyValueSpecifyingQuantity,
        ?string $targetId = null,
        ?string $userId = "#{userId}",
    ): VerifyCounterValueByUserId {
        return (new VerifyCounterValueByUserId(
            $this->namespaceName,
            $counterName,
            $verifyType,
            $value,
            $multiplyValueSpecifyingQuantity,
            $targetId,
            $userId,
        ));
    }

    public function verifyContribution(
        string $counterName,
        string $verifyType,
        int $value,
        bool $multiplyValueSpecifyingQuantity,
        ?string $targetId = null,
        ?string $userId = "#{userId}",
    ): VerifyContributionByUserId {
        return (new VerifyContributionByUserId(
            $this->namespaceName,
            $counterName,
            $verifyType,
            $value,
            $multiplyValueSpecifyingQuantity,
            $targetId,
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
            ],
        ))->str(
        );
    }
}
