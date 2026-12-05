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

namespace Gs2Cdk\Log\Model\Enums;


enum ResourceFlowNodeKind {
    case PIVOT;
    case RESOURCE;
    case PROCESS;
    case RESOURCE_GROUP;
    case PROCESS_GROUP;
    case OTHER;
    case NOTHING;
    case BALANCE;
    case CONTEXT;
    case CONTEXT_GROUP;

    public function toString(): String {
        switch ($this) {
            case self::PIVOT:
                return "pivot";
            case self::RESOURCE:
                return "resource";
            case self::PROCESS:
                return "process";
            case self::RESOURCE_GROUP:
                return "resourceGroup";
            case self::PROCESS_GROUP:
                return "processGroup";
            case self::OTHER:
                return "other";
            case self::NOTHING:
                return "nothing";
            case self::BALANCE:
                return "balance";
            case self::CONTEXT:
                return "context";
            case self::CONTEXT_GROUP:
                return "contextGroup";
        }
        return "unknown";
    }
}
