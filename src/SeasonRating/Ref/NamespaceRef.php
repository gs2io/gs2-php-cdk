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
namespace Gs2Cdk\SeasonRating\Ref;

use Gs2Cdk\Core\Func\GetAttr;
use Gs2Cdk\Core\Func\Join;
use Gs2Cdk\SeasonRating\Ref\SeasonModelRef;
use Gs2Cdk\SeasonRating\Ref\MasterDataObjectRef;
use Gs2Cdk\SeasonRating\Ref\MatchSessionRef;
use Gs2Cdk\SeasonRating\Ref\VoteRef;
use Gs2Cdk\SeasonRating\StampSheet\MarkSeasonRewardReceivedByUserId;

class NamespaceRef {
    private string $namespaceName;

    public function __construct(
        string $namespaceName,
    ) {
        $this->namespaceName = $namespaceName;
    }

    public function seasonModel(
        string $seasonName,
    ): SeasonModelRef {
        return (new SeasonModelRef(
            $this->namespaceName,
            $seasonName,
        ));
    }

    public function markSeasonRewardReceived(
        string $seasonName,
        ?string $userId = "#{userId}",
    ): MarkSeasonRewardReceivedByUserId {
        return (new MarkSeasonRewardReceivedByUserId(
            $this->namespaceName,
            $seasonName,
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
                "seasonRating",
                $this->namespaceName,
            ],
        ))->str(
        );
    }
}
