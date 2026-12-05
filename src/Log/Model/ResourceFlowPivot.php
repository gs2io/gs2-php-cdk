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
namespace Gs2Cdk\Log\Model;
use Gs2Cdk\Log\Model\Options\ResourceFlowPivotOptions;
use Gs2Cdk\Log\Model\Enums\ResourceFlowPivotPivotType;

class ResourceFlowPivot {
    private ResourceFlowPivotPivotType $pivotType;
    private string $key;
    private int $units;

    public function __construct(
        ResourceFlowPivotPivotType $pivotType,
        string $key,
        int $units,
        ?ResourceFlowPivotOptions $options = null,
    ) {
        $this->pivotType = $pivotType;
        $this->key = $key;
        $this->units = $units;
    }

    public function properties(
    ): array {
        $properties = [];

        if ($this->pivotType != null) {
            $properties["pivotType"] = $this->pivotType?->toString(
            );
        }
        if ($this->key != null) {
            $properties["key"] = $this->key;
        }
        if ($this->units != null) {
            $properties["units"] = $this->units;
        }

        return $properties;
    }
}
