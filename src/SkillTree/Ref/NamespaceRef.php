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
namespace Gs2Cdk\SkillTree\Ref;

use Gs2Cdk\Core\Func\GetAttr;
use Gs2Cdk\Core\Func\Join;
use Gs2Cdk\SkillTree\Ref\NodeModelRef;
use Gs2Cdk\SkillTree\Ref\MasterDataObjectRef;
use Gs2Cdk\SkillTree\StampSheet\MarkReleaseByUserId;
use Gs2Cdk\SkillTree\StampSheet\MarkResetByUserId;
use Gs2Cdk\SkillTree\StampSheet\VerifyStatusByUserId;

class NamespaceRef {
    private string $namespaceName;

    public function __construct(
        string $namespaceName,
    ) {
        $this->namespaceName = $namespaceName;
    }

    public function nodeModel(
        string $nodeModelName,
    ): NodeModelRef {
        return (new NodeModelRef(
            $this->namespaceName,
            $nodeModelName,
        ));
    }

    public function markRelease(
        string $propertyId,
        array $nodeModelNames,
        ?array $revertAcquireActions = null,
        ?string $userId = "#{userId}",
    ): MarkReleaseByUserId {
        return (new MarkReleaseByUserId(
            $this->namespaceName,
            $propertyId,
            $nodeModelNames,
            $revertAcquireActions,
            $userId,
        ));
    }

    public function markReset(
        string $propertyId,
        ?int $expectedRevision = null,
        ?string $userId = "#{userId}",
    ): MarkResetByUserId {
        return (new MarkResetByUserId(
            $this->namespaceName,
            $propertyId,
            $expectedRevision,
            $userId,
        ));
    }

    public function verifyStatus(
        string $propertyId,
        string $nodeModelName,
        string $verifyType,
        ?string $userId = "#{userId}",
    ): VerifyStatusByUserId {
        return (new VerifyStatusByUserId(
            $this->namespaceName,
            $propertyId,
            $nodeModelName,
            $verifyType,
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
                "skillTree",
                $this->namespaceName,
            ],
        ))->str(
        );
    }
}
