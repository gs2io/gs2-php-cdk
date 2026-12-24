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
namespace Gs2Cdk\Account\Model;
use Gs2Cdk\Account\Model\Options\RevocationSettingOptions;

class RevocationSetting {
    private bool $revokeOnDeleteTakeOver;
    private bool $revokeOnDeleteAccount;

    public function __construct(
        bool $revokeOnDeleteTakeOver,
        bool $revokeOnDeleteAccount,
        ?RevocationSettingOptions $options = null,
    ) {
        $this->revokeOnDeleteTakeOver = $revokeOnDeleteTakeOver;
        $this->revokeOnDeleteAccount = $revokeOnDeleteAccount;
    }

    public function properties(
    ): array {
        $properties = [];

        if ($this->revokeOnDeleteTakeOver != null) {
            $properties["revokeOnDeleteTakeOver"] = $this->revokeOnDeleteTakeOver;
        }
        if ($this->revokeOnDeleteAccount != null) {
            $properties["revokeOnDeleteAccount"] = $this->revokeOnDeleteAccount;
        }

        return $properties;
    }
}
