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
namespace Gs2Cdk\Matchmaking\Model\Options;
use Gs2Cdk\Core\Model\TransactionSetting;
use Gs2Cdk\Matchmaking\Model\TransactionSettingV2;
use Gs2Cdk\Core\Model\ScriptSetting;
use Gs2Cdk\Core\Model\NotificationSetting;
use Gs2Cdk\Core\Model\LogSetting;
use Gs2Cdk\Matchmaking\Model\Enums\NamespaceEnableDisconnectDetection;
use Gs2Cdk\Matchmaking\Model\Enums\NamespaceCreateGatheringTriggerType;
use Gs2Cdk\Matchmaking\Model\Enums\NamespaceCompleteMatchmakingTriggerType;
use Gs2Cdk\Matchmaking\Model\Enums\NamespaceEnableCollaborateSeasonRating;
use Gs2Cdk\Matchmaking\Model\Enums\NamespaceEnableCollaborateChat;

class NamespaceOptions {
    public ?string $description;
    /** @deprecated */
    public ?TransactionSetting $transactionSetting;
    public ?TransactionSettingV2 $transactionSettingV2;
    public ?bool $enableRating;
    public ?NamespaceEnableDisconnectDetection $enableDisconnectDetection;
    public ?int $disconnectDetectionTimeoutSeconds;
    public ?NamespaceCreateGatheringTriggerType $createGatheringTriggerType;
    public ?string $createGatheringTriggerRealtimeNamespaceId;
    public ?string $createGatheringTriggerScriptId;
    public ?NamespaceCompleteMatchmakingTriggerType $completeMatchmakingTriggerType;
    public ?string $completeMatchmakingTriggerRealtimeNamespaceId;
    public ?string $completeMatchmakingTriggerScriptId;
    public ?NamespaceEnableCollaborateSeasonRating $enableCollaborateSeasonRating;
    public ?string $collaborateSeasonRatingNamespaceId;
    public ?int $collaborateSeasonRatingTtl;
    public ?NamespaceEnableCollaborateChat $enableCollaborateChat;
    public ?string $collaborateChatNamespaceId;
    public ?ScriptSetting $changeRatingScript;
    public ?NotificationSetting $joinNotification;
    public ?NotificationSetting $leaveNotification;
    public ?NotificationSetting $completeNotification;
    public ?NotificationSetting $changeRatingNotification;
    public ?LogSetting $logSetting;
    
    public function __construct(
        ?string $description = null,
        ?TransactionSetting $transactionSetting = null,
        ?TransactionSettingV2 $transactionSettingV2 = null,
        ?bool $enableRating = null,
        ?NamespaceEnableDisconnectDetection $enableDisconnectDetection = null,
        ?int $disconnectDetectionTimeoutSeconds = null,
        ?NamespaceCreateGatheringTriggerType $createGatheringTriggerType = null,
        ?string $createGatheringTriggerRealtimeNamespaceId = null,
        ?string $createGatheringTriggerScriptId = null,
        ?NamespaceCompleteMatchmakingTriggerType $completeMatchmakingTriggerType = null,
        ?string $completeMatchmakingTriggerRealtimeNamespaceId = null,
        ?string $completeMatchmakingTriggerScriptId = null,
        ?NamespaceEnableCollaborateSeasonRating $enableCollaborateSeasonRating = null,
        ?string $collaborateSeasonRatingNamespaceId = null,
        ?int $collaborateSeasonRatingTtl = null,
        ?NamespaceEnableCollaborateChat $enableCollaborateChat = null,
        ?string $collaborateChatNamespaceId = null,
        ?ScriptSetting $changeRatingScript = null,
        ?NotificationSetting $joinNotification = null,
        ?NotificationSetting $leaveNotification = null,
        ?NotificationSetting $completeNotification = null,
        ?NotificationSetting $changeRatingNotification = null,
        ?LogSetting $logSetting = null,
    ) {
        $this->description = $description;
        $this->transactionSetting = $transactionSetting;
        $this->transactionSettingV2 = $transactionSettingV2;
        $this->enableRating = $enableRating;
        $this->enableDisconnectDetection = $enableDisconnectDetection;
        $this->disconnectDetectionTimeoutSeconds = $disconnectDetectionTimeoutSeconds;
        $this->createGatheringTriggerType = $createGatheringTriggerType;
        $this->createGatheringTriggerRealtimeNamespaceId = $createGatheringTriggerRealtimeNamespaceId;
        $this->createGatheringTriggerScriptId = $createGatheringTriggerScriptId;
        $this->completeMatchmakingTriggerType = $completeMatchmakingTriggerType;
        $this->completeMatchmakingTriggerRealtimeNamespaceId = $completeMatchmakingTriggerRealtimeNamespaceId;
        $this->completeMatchmakingTriggerScriptId = $completeMatchmakingTriggerScriptId;
        $this->enableCollaborateSeasonRating = $enableCollaborateSeasonRating;
        $this->collaborateSeasonRatingNamespaceId = $collaborateSeasonRatingNamespaceId;
        $this->collaborateSeasonRatingTtl = $collaborateSeasonRatingTtl;
        $this->enableCollaborateChat = $enableCollaborateChat;
        $this->collaborateChatNamespaceId = $collaborateChatNamespaceId;
        $this->changeRatingScript = $changeRatingScript;
        $this->joinNotification = $joinNotification;
        $this->leaveNotification = $leaveNotification;
        $this->completeNotification = $completeNotification;
        $this->changeRatingNotification = $changeRatingNotification;
        $this->logSetting = $logSetting;
    }}

