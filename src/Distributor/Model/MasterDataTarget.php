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
namespace Gs2Cdk\Distributor\Model;
use Gs2Cdk\Distributor\Model\Options\MasterDataTargetOptions;

class MasterDataTarget {
    private string $service;
    private string $namespaceName;

    public function __construct(
        string $service,
        string $namespaceName,
        ?MasterDataTargetOptions $options = null,
    ) {
        $this->service = $service;
        $this->namespaceName = $namespaceName;
    }

    public function properties(
    ): array {
        $properties = [];

        if ($this->service != null) {
            $properties["service"] = $this->service;
        }
        if ($this->namespaceName != null) {
            $properties["namespaceName"] = $this->namespaceName;
        }

        return $properties;
    }
}
