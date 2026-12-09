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
namespace Gs2Cdk\Friend\Model;

use Gs2Cdk\Core\Model\CdkResource;
use Gs2Cdk\Core\Model\Stack;
use Gs2Cdk\Core\Func\GetAttr;
use Gs2Cdk\Core\Model\TransactionSetting;
use Gs2Cdk\Friend\Model\TransactionSettingV2;
use Gs2Cdk\Core\Model\ScriptSetting;
use Gs2Cdk\Core\Model\NotificationSetting;
use Gs2Cdk\Core\Model\LogSetting;

use Gs2Cdk\Friend\Ref\NamespaceRef;

use Gs2Cdk\Friend\Model\Options\NamespaceOptions;

class Namespace_ extends CdkResource {
    private Stack $stack;
    private string $name;
    private ?string $description = null;
    /** @deprecated */
    private ?TransactionSetting $transactionSetting = null;
    private ?TransactionSettingV2 $transactionSettingV2 = null;
    private ?bool $enableBlackListRestriction = null;
    private ?ScriptSetting $followScript = null;
    private ?ScriptSetting $unfollowScript = null;
    private ?ScriptSetting $sendRequestScript = null;
    private ?ScriptSetting $cancelRequestScript = null;
    private ?ScriptSetting $acceptRequestScript = null;
    private ?ScriptSetting $rejectRequestScript = null;
    private ?ScriptSetting $deleteFriendScript = null;
    private ?ScriptSetting $updateProfileScript = null;
    private ?NotificationSetting $followNotification = null;
    private ?NotificationSetting $receiveRequestNotification = null;
    private ?NotificationSetting $cancelRequestNotification = null;
    private ?NotificationSetting $acceptRequestNotification = null;
    private ?NotificationSetting $rejectRequestNotification = null;
    private ?NotificationSetting $deleteFriendNotification = null;
    private ?LogSetting $logSetting = null;

    public function __construct(
        Stack $stack,
        string $name,
        ?NamespaceOptions $options = null,
    ) {
        parent::__construct(
            "Friend_Namespace_" . $name
        );

        $this->stack = $stack;
        $this->name = $name;
        $this->description = $options?->description ?? null;
        $this->transactionSetting = $options?->transactionSetting ?? null;
        $this->transactionSettingV2 = $options?->transactionSettingV2 ?? null;
        $this->enableBlackListRestriction = $options?->enableBlackListRestriction ?? null;
        $this->followScript = $options?->followScript ?? null;
        $this->unfollowScript = $options?->unfollowScript ?? null;
        $this->sendRequestScript = $options?->sendRequestScript ?? null;
        $this->cancelRequestScript = $options?->cancelRequestScript ?? null;
        $this->acceptRequestScript = $options?->acceptRequestScript ?? null;
        $this->rejectRequestScript = $options?->rejectRequestScript ?? null;
        $this->deleteFriendScript = $options?->deleteFriendScript ?? null;
        $this->updateProfileScript = $options?->updateProfileScript ?? null;
        $this->followNotification = $options?->followNotification ?? null;
        $this->receiveRequestNotification = $options?->receiveRequestNotification ?? null;
        $this->cancelRequestNotification = $options?->cancelRequestNotification ?? null;
        $this->acceptRequestNotification = $options?->acceptRequestNotification ?? null;
        $this->rejectRequestNotification = $options?->rejectRequestNotification ?? null;
        $this->deleteFriendNotification = $options?->deleteFriendNotification ?? null;
        $this->logSetting = $options?->logSetting ?? null;
        $stack->addResource(
            $this,
        );
    }


    public function alternateKeys(
    ) {
        return "name";
    }

    public function resourceType(
    ): string {
        return "GS2::Friend::Namespace";
    }

    public function properties(
    ): array {
        $properties = [];

        if ($this->name != null) {
            $properties["Name"] = $this->name;
        }
        if ($this->description != null) {
            $properties["Description"] = $this->description;
        }
        if ($this->transactionSetting != null) {
            $properties["TransactionSetting"] = $this->transactionSetting?->properties(
            );
        }
        if ($this->transactionSettingV2 != null) {
            $properties["TransactionSettingV2"] = $this->transactionSettingV2?->properties(
            );
        }
        if ($this->enableBlackListRestriction != null) {
            $properties["EnableBlackListRestriction"] = $this->enableBlackListRestriction;
        }
        if ($this->followScript != null) {
            $properties["FollowScript"] = $this->followScript?->properties(
            );
        }
        if ($this->unfollowScript != null) {
            $properties["UnfollowScript"] = $this->unfollowScript?->properties(
            );
        }
        if ($this->sendRequestScript != null) {
            $properties["SendRequestScript"] = $this->sendRequestScript?->properties(
            );
        }
        if ($this->cancelRequestScript != null) {
            $properties["CancelRequestScript"] = $this->cancelRequestScript?->properties(
            );
        }
        if ($this->acceptRequestScript != null) {
            $properties["AcceptRequestScript"] = $this->acceptRequestScript?->properties(
            );
        }
        if ($this->rejectRequestScript != null) {
            $properties["RejectRequestScript"] = $this->rejectRequestScript?->properties(
            );
        }
        if ($this->deleteFriendScript != null) {
            $properties["DeleteFriendScript"] = $this->deleteFriendScript?->properties(
            );
        }
        if ($this->updateProfileScript != null) {
            $properties["UpdateProfileScript"] = $this->updateProfileScript?->properties(
            );
        }
        if ($this->followNotification != null) {
            $properties["FollowNotification"] = $this->followNotification?->properties(
            );
        }
        if ($this->receiveRequestNotification != null) {
            $properties["ReceiveRequestNotification"] = $this->receiveRequestNotification?->properties(
            );
        }
        if ($this->cancelRequestNotification != null) {
            $properties["CancelRequestNotification"] = $this->cancelRequestNotification?->properties(
            );
        }
        if ($this->acceptRequestNotification != null) {
            $properties["AcceptRequestNotification"] = $this->acceptRequestNotification?->properties(
            );
        }
        if ($this->rejectRequestNotification != null) {
            $properties["RejectRequestNotification"] = $this->rejectRequestNotification?->properties(
            );
        }
        if ($this->deleteFriendNotification != null) {
            $properties["DeleteFriendNotification"] = $this->deleteFriendNotification?->properties(
            );
        }
        if ($this->logSetting != null) {
            $properties["LogSetting"] = $this->logSetting?->properties(
            );
        }

        return $properties;
    }

    public function ref(
    ): NamespaceRef {
        return (new NamespaceRef(
            $this->name,
        ));
    }

    public function getAttrNamespaceId(
    ): GetAttr {
        return (new GetAttr(
            $this,
            "Item.NamespaceId",
            null,
        ));
    }
}
