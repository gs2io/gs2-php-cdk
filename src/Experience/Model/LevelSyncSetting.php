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
namespace Gs2Cdk\Experience\Model;
use Gs2Cdk\Experience\Model\Options\LevelSyncSettingOptions;
use Gs2Cdk\Experience\Model\Enums\LevelSyncSettingExceedRankCap;

class LevelSyncSetting {
    private int $sourceCount;
    private int $initialCapacity;
    private int $maxCapacity;
    private LevelSyncSettingExceedRankCap $exceedRankCap;

    public function __construct(
        int $sourceCount,
        int $initialCapacity,
        int $maxCapacity,
        LevelSyncSettingExceedRankCap $exceedRankCap,
        ?LevelSyncSettingOptions $options = null,
    ) {
        $this->sourceCount = $sourceCount;
        $this->initialCapacity = $initialCapacity;
        $this->maxCapacity = $maxCapacity;
        $this->exceedRankCap = $exceedRankCap;
    }

    public function properties(
    ): array {
        $properties = [];

        if ($this->sourceCount != null) {
            $properties["sourceCount"] = $this->sourceCount;
        }
        if ($this->initialCapacity != null) {
            $properties["initialCapacity"] = $this->initialCapacity;
        }
        if ($this->maxCapacity != null) {
            $properties["maxCapacity"] = $this->maxCapacity;
        }
        if ($this->exceedRankCap != null) {
            $properties["exceedRankCap"] = $this->exceedRankCap?->toString(
            );
        }

        return $properties;
    }
}
