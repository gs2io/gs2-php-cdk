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
namespace Gs2Cdk\SerialKey\Model;
use Gs2Cdk\SerialKey\Model\Options\LockoutSettingOptions;

class LockoutSetting {
    private int $maxFailedAttempts;
    private int $countingPeriodMinutes;
    private int $lockoutMinutes;

    public function __construct(
        int $maxFailedAttempts,
        int $countingPeriodMinutes,
        int $lockoutMinutes,
        ?LockoutSettingOptions $options = null,
    ) {
        $this->maxFailedAttempts = $maxFailedAttempts;
        $this->countingPeriodMinutes = $countingPeriodMinutes;
        $this->lockoutMinutes = $lockoutMinutes;
    }

    public function properties(
    ): array {
        $properties = [];

        if ($this->maxFailedAttempts != null) {
            $properties["maxFailedAttempts"] = $this->maxFailedAttempts;
        }
        if ($this->countingPeriodMinutes != null) {
            $properties["countingPeriodMinutes"] = $this->countingPeriodMinutes;
        }
        if ($this->lockoutMinutes != null) {
            $properties["lockoutMinutes"] = $this->lockoutMinutes;
        }

        return $properties;
    }
}
